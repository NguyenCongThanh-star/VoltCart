<?php

namespace Tests\Feature\Http;

use App\Models\Cart;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

class GuestShoppingTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private function startGuestSession(): void
    {
        // Send the same session cookie for both HTML and JSON requests.
        $this->withCredentials()->withCookie(config('session.cookie'), Str::random(40));
    }

    public static function paymentMethods(): array
    {
        return [[Order::PAYMENT_COD], [Order::PAYMENT_BANK_TRANSFER]];
    }

    #[DataProvider('paymentMethods')]
    public function test_guest_can_browse_adjust_cart_apply_coupon_and_order(string $payment): void
    {
        $this->startGuestSession();
        $product = $this->makeProduct(['name' => 'Nova 16', 'is_featured' => true, 'stock' => 2]);
        $other = $this->makeProduct(['name' => 'Nova 8', 'ram_gb' => 8, 'guest_price' => 3_000_000]);
        $coupon = $this->makeCoupon();

        $this->get('/')->assertOk()->assertSee($product->name)->assertSee('Xem tất cả sản phẩm');
        $this->get('/products?q=Nova&sort=price-asc')->assertOk()->assertSee('2 sản phẩm')
            ->assertSeeInOrder([$product->name, $other->name]);
        $this->get(route('products.index', [
            'category' => $product->category->slug, 'brand' => [$product->brand->slug],
            'ram' => [16], 'min_price' => 2_000_000, 'max_price' => 2_000_000,
        ]))->assertOk()->assertSee($product->name)->assertDontSee($other->name);
        $this->get(route('products.show', $product->slug))->assertOk()
            ->assertSee('2.000.000')->assertSee('1.800.000')->assertSee('Thêm vào giỏ hàng');

        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1])
            ->assertOk()->assertJsonPath('cart.price_type', 'guest')->assertJsonPath('cart.subtotal', 2_000_000);
        $this->get('/cart')->assertOk()->assertSee('<span id="cart-count">1</span>', false)
            ->assertSee('aria-current="step"', false);
        $this->postJson('/cart/coupon', ['code' => $coupon->code])->assertUnprocessable()
            ->assertJsonPath('code', 'COUPON_MIN_NOT_MET');
        $this->patchJson("/cart/items/{$product->id}", ['quantity' => 2])->assertOk();
        $this->patchJson("/cart/items/{$product->id}", ['quantity' => 3])
            ->assertUnprocessable()->assertJsonPath('cart.count', 2);
        $total = 4_000_000 - 200_000 + OrderService::SHIPPING_FEE;
        $this->postJson('/cart/coupon', ['code' => $coupon->code])
            ->assertOk()->assertJsonPath('cart.total', $total);
        $this->get('/checkout')->assertOk()->assertSee('value="'.$total.'"', false);
        $payload = $this->customer() + ['payment_method' => $payment, 'expected_total' => $total];
        $payload['customer_phone'] = '090 999 8887';
        $this->post('/checkout', $payload)->assertRedirect(route('checkout.confirmation'));
        $order = Order::sole();
        $this->assertNull($order->user_id);
        $this->assertSame('0909998887', $order->customer_phone);
        $this->assertSame($payment, $order->payment_method);
        $this->assertEquals($total, $order->total());
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertDatabaseCount('carts', 0);
        $confirmation = $this->get('/checkout/confirmation')->assertOk()->assertSee($order->code);
        if ($payment === Order::PAYMENT_BANK_TRANSFER) {
            $confirmation->assertSee('Thông tin chuyển khoản');
        } else {
            $confirmation->assertDontSee('Thông tin chuyển khoản');
        }
        $this->post('/checkout', $payload)->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('orders', 1);
        $this->assertGuest();
    }

    public function test_guest_can_remove_coupon_and_last_item_and_cannot_buy_sold_out_products(): void
    {
        $this->startGuestSession();
        $product = $this->makeProduct();
        $coupon = $this->makeCoupon();
        $this->get('/products?q=no-such-product')->assertOk()->assertSee('Không tìm thấy sản phẩm');
        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2])->assertOk();
        $this->postJson('/cart/coupon', ['code' => $coupon->code])->assertOk()->assertJsonPath('cart.discount', 200_000);
        $this->deleteJson('/cart/coupon')->assertOk()->assertJsonPath('cart.discount', 0);
        $this->deleteJson("/cart/items/{$product->id}")->assertOk()->assertJsonPath('cart.count', 0)
            ->assertJsonPath('cart.can_checkout', false);
        $product->update(['stock' => 0]);
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee('Hết hàng');
        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1])
            ->assertUnprocessable()->assertJsonPath('code', 'PRODUCT_UNAVAILABLE');
        $this->get('/checkout')->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_carts_are_separate_and_bad_input_does_not_place_an_order(): void
    {
        $this->startGuestSession();
        $this->get('/checkout')->assertRedirect(route('cart.index'));
        $product = $this->makeProduct();
        $this->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1])->assertOk();
        $payload = $this->customer() + ['payment_method' => 'cod', 'expected_total' => 1];
        $this->from('/checkout')->post('/checkout', ['customer_phone' => '123'] + $payload)
            ->assertSessionHasErrors('customer_phone');
        $this->post('/checkout', $payload)->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $product->fresh()->stock);
        $this->startGuestSession();
        $this->getJson('/cart')->assertOk()->assertJsonPath('cart.count', 0);
        $this->get('/checkout/confirmation')->assertRedirect(route('home'));
        $this->assertSame(1, Cart::count());
    }
}
