<?php

namespace Tests\Feature;

use App\Exceptions\BusinessRuleException;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Cart, coupon, checkout and order rules (R-05 to R-19), through the real routes and services.
 * A member is used because a guest cart is found by the session id, which changes on every test request.
 */
class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::create([
            'name' => 'Cart Member',
            'email' => 'cart.member@example.com',
            'password' => 'Tst#Member2026!',
        ]);
    }

    private function product(int $stock = 5, int $memberPrice = 1000000, bool $categoryActive = true): Product
    {
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category-'.uniqid(),
            'is_active' => $categoryActive,
        ]);
        $brand = Brand::firstOrCreate(['slug' => 'test-brand'], ['name' => 'Test Brand']);

        return Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Product',
            'slug' => 'test-product-'.uniqid(),
            'guest_price' => $memberPrice + 100000,
            'member_price' => $memberPrice,
            'stock' => $stock,
            'status' => Product::STATUS_ACTIVE,
        ]);
    }

    private function addToCart(Product $product, int $quantity): TestResponse
    {
        return $this->actingAs($this->member)
            ->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => $quantity]);
    }

    private function checkout(int $expectedTotal): TestResponse
    {
        return $this->actingAs($this->member)->post('/checkout', [
            'customer_name' => 'Cart Member',
            'customer_email' => 'cart.member@example.com',
            'customer_phone' => '0900000009',
            'shipping_address' => '1 Đường Test, Quận 1, TP.HCM',
            'payment_method' => Order::PAYMENT_COD,
            'expected_total' => $expectedTotal,
        ]);
    }

    public function test_quantity_cannot_go_above_the_stock(): void
    {
        $product = $this->product(stock: 3);

        $this->addToCart($product, 2)->assertOk()->assertJsonPath('cart.count', 2);

        // R-06: 2 + 2 > 3, the cart keeps 2.
        $this->addToCart($product, 2)
            ->assertStatus(422)
            ->assertJsonPath('code', 'NOT_ENOUGH_STOCK')
            ->assertJsonPath('cart.count', 2);
    }

    public function test_a_product_of_an_inactive_category_cannot_be_bought(): void
    {
        $product = $this->product();
        $this->addToCart($product, 1)->assertOk();

        $product->category->update(['is_active' => false]);

        $this->addToCart($product, 1)
            ->assertStatus(422)
            ->assertJsonPath('code', 'PRODUCT_UNAVAILABLE');

        $this->actingAs($this->member)->getJson('/cart')
            ->assertJsonPath('cart.items.0.problem', 'unavailable')
            ->assertJsonPath('cart.can_checkout', false);
    }

    public function test_the_coupon_is_removed_when_the_subtotal_drops_below_its_minimum(): void
    {
        $product = $this->product(memberPrice: 2000000);
        Coupon::create(['code' => 'VOLT200K', 'discount_amount' => 200000, 'min_order_amount' => 3000000, 'is_active' => true]);

        $this->addToCart($product, 2)->assertOk();

        $this->actingAs($this->member)->postJson('/cart/coupon', ['code' => 'volt200k'])
            ->assertOk()
            ->assertJsonPath('cart.discount', 200000)
            ->assertJsonPath('cart.total', 4000000 - 200000 + OrderService::SHIPPING_FEE);

        // R-13: 2,000,000 is below the 3,000,000 minimum.
        $this->actingAs($this->member)->patchJson("/cart/items/{$product->id}", ['quantity' => 1])
            ->assertOk()
            ->assertJsonPath('cart.coupon', null)
            ->assertJsonPath('cart.discount', 0)
            ->assertJsonPath('notices.0.code', 'COUPON_REMOVED');
    }

    public function test_checkout_creates_the_order_and_takes_the_stock(): void
    {
        $product = $this->product(stock: 5, memberPrice: 1000000);
        $this->addToCart($product, 2)->assertOk();

        $this->checkout(2000000 + OrderService::SHIPPING_FEE)
            ->assertRedirect(route('checkout.confirmation'))
            ->assertSessionHas('placed_order_id');

        $order = Order::with('items')->sole();
        $this->assertSame(Order::STATUS_PENDING, $order->status);                // R-16
        $this->assertEquals($this->member->id, $order->user_id);
        $this->assertSame(1000000, $order->items->sole()->unit_price);           // member price copied (R-02, R-04)
        $this->assertSame(2000000 + OrderService::SHIPPING_FEE, $order->total()); // R-15
        $this->assertMatchesRegularExpression('/^VC-\d{8}-0001$/', $order->code);
        $this->assertSame(3, $product->fresh()->stock);                          // R-08
        $this->assertNull(Cart::where('user_id', $this->member->id)->first());

        // The member can go straight from the confirmation to the page that follows the order.
        $this->get(route('checkout.confirmation'))->assertSee(route('account.orders.show', $order));
    }

    public function test_checkout_refuses_a_total_the_customer_did_not_see(): void
    {
        $product = $this->product(stock: 5, memberPrice: 1000000);
        $this->addToCart($product, 1)->assertOk();

        // The price changes after the checkout page showed 1,030,000.
        $product->update(['member_price' => 1200000]);

        $this->checkout(1000000 + OrderService::SHIPPING_FEE)
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_order_codes_count_up_and_cancelling_returns_the_stock_once(): void
    {
        $product = $this->product(stock: 5, memberPrice: 1000000);

        $this->addToCart($product, 1)->assertOk();
        $this->checkout(1000000 + OrderService::SHIPPING_FEE)->assertRedirect(route('checkout.confirmation'));
        $this->addToCart($product, 2)->assertOk();
        $this->checkout(2000000 + OrderService::SHIPPING_FEE)->assertRedirect(route('checkout.confirmation'));

        [$first, $second] = Order::orderBy('id')->get()->all();
        $this->assertStringEndsWith('-0001', $first->code);
        $this->assertStringEndsWith('-0002', $second->code);
        $this->assertSame(2, $product->fresh()->stock);

        $orders = app(OrderService::class);
        $orders->changeStatus($second, Order::STATUS_CANCELLED);
        $this->assertSame(4, $product->fresh()->stock); // R-09

        try {
            $orders->changeStatus($second, Order::STATUS_CANCELLED);
            $this->fail('A cancelled order was cancelled again.');
        } catch (BusinessRuleException $e) {
            $this->assertSame('INVALID_STATUS_CHANGE', $e->errorCode); // R-19
        }
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_an_administrator_lands_on_the_admin_dashboard_after_login(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin.test@example.com', 'password' => 'Tst#Admin2026!']);
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->post('/login', ['email' => 'admin.test@example.com', 'password' => 'Tst#Admin2026!'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($this->member)->get('/admin')->assertForbidden();
    }

    public function test_the_layout_has_the_csrf_token_and_the_real_cart_count(): void
    {
        $this->addToCart($this->product(), 3)->assertOk();

        $this->actingAs($this->member)->get('/')
            ->assertOk()
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('<span id="cart-count">3</span>', false);
    }

    public function test_array_query_values_do_not_crash_the_pages(): void
    {
        $this->get('/?q[]=x')->assertOk();
        $this->get('/products?q[]=x&sort[]=y&min_price[]=1')->assertOk();
    }
}
