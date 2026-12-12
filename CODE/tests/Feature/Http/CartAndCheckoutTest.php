<?php

namespace Tests\Feature\Http;

use App\Models\Cart;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * The cart JSON endpoints (C-10, C-11, C-13, CART_API.md) and POST /checkout (C-14 to C-16).
 * A logged-in member is used, because the member cart is found by user_id
 * and does not depend on the session id between requests.
 */
class CartAndCheckoutTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    // --- Cart JSON ----------------------------------------------------------

    public function test_add_to_cart_returns_the_new_cart(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['member_price' => 1_800_000]);

        $this->actingAs($member)
            ->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'cart' => [
                    'count' => 2,
                    'subtotal' => 3_600_000,
                    'shipping_fee' => OrderService::SHIPPING_FEE,
                    'price_type' => 'member',
                    'can_checkout' => true,
                ],
                'notices' => [],
            ]);
    }

    public function test_too_many_returns_422_with_the_unchanged_cart(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['stock' => 3]);
        $this->actingAs($member)->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2]);

        $this->patchJson("/cart/items/{$product->id}", ['quantity' => 9])
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
                'code' => 'NOT_ENOUGH_STOCK',
                'cart' => ['count' => 2],
            ])
            ->assertJsonStructure(['errors' => ['quantity']]);
    }

    public function test_invalid_input_returns_a_validation_error(): void
    {
        $member = $this->makeMember();

        $this->actingAs($member)
            ->postJson('/cart/items', ['product_id' => 'abc', 'quantity' => 0])
            ->assertStatus(422)
            ->assertJson(['ok' => false, 'code' => 'VALIDATION']);
    }

    public function test_coupon_can_be_applied_and_removed(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['member_price' => 3_500_000]);
        $coupon = $this->makeCoupon(discount: 200_000, minimum: 3_000_000);
        $this->actingAs($member)->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 1]);

        $this->postJson('/cart/coupon', ['code' => strtolower($coupon->code)])
            ->assertOk()
            ->assertJson(['cart' => ['discount' => 200_000, 'coupon' => ['code' => $coupon->code]]]);

        $this->deleteJson('/cart/coupon')
            ->assertOk()
            ->assertJson(['cart' => ['discount' => 0, 'coupon' => null]]);
    }

    public function test_removing_a_line_updates_the_count(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct();
        $this->actingAs($member)->postJson('/cart/items', ['product_id' => $product->id, 'quantity' => 2]);

        $this->deleteJson("/cart/items/{$product->id}")
            ->assertOk()
            ->assertJson(['cart' => ['count' => 0, 'total' => 0]]);
    }

    // --- Checkout -----------------------------------------------------------

    public function test_checkout_creates_the_order_and_shows_the_confirmation(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['stock' => 5]);
        $cart = $this->memberCart($member);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $response = $this->actingAs($member)->post('/checkout', [
            'customer_name' => '  Test Buyer ',
            'customer_email' => 'Buyer@VoltCart.TEST',
            'customer_phone' => '0909 998 887',
            'shipping_address' => '50 Test Road',
            'payment_method' => Order::PAYMENT_BANK_TRANSFER,
            'expected_total' => 2 * 1_800_000 + OrderService::SHIPPING_FEE,  // member price, as shown on the page
        ]);

        $response->assertRedirect(route('checkout.confirmation'));
        $order = Order::where('user_id', $member->id)->latest('id')->first();
        $response->assertSessionHas('placed_order_id', $order->id);

        $this->assertSame('buyer@voltcart.test', $order->customer_email);
        $this->assertSame('0909998887', $order->customer_phone);
        $this->assertSame('Test Buyer', $order->customer_name);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertNull(Cart::find($cart->id));
    }

    public function test_checkout_form_errors_create_nothing(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct();
        $this->memberCart($member)->items()->create(['product_id' => $product->id, 'quantity' => 1]);
        $ordersBefore = Order::count();

        $this->actingAs($member)->post('/checkout', [
            'customer_name' => '',
            'customer_email' => 'not-an-email',
            'customer_phone' => '12345',
            'shipping_address' => 'Somewhere',
            'payment_method' => 'credit_card',
        ])->assertSessionHasErrors(['customer_name', 'customer_email', 'customer_phone', 'payment_method', 'expected_total']);

        $this->assertSame($ordersBefore, Order::count());
    }

    public function test_checkout_with_a_stock_problem_goes_back_to_the_cart(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['stock' => 5]);
        $this->memberCart($member)->items()->create(['product_id' => $product->id, 'quantity' => 4]);
        $product->update(['stock' => 1]);

        $this->actingAs($member)->post('/checkout', [
            'customer_name' => 'Test Buyer',
            'customer_email' => 'buyer@voltcart.test',
            'customer_phone' => '0909998887',
            'shipping_address' => '50 Test Road',
            'payment_method' => Order::PAYMENT_COD,
            'expected_total' => 4 * 1_800_000 + OrderService::SHIPPING_FEE,
        ])->assertRedirect(route('cart.index'))->assertSessionHas('error');

        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_confirmation_without_a_placed_order_goes_home(): void
    {
        $this->get('/checkout/confirmation')->assertRedirect(route('home'));
    }
}
