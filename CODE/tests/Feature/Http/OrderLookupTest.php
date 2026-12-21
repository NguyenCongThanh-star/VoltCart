<?php

namespace Tests\Feature\Http;

use App\Http\Controllers\Shop\OrderLookupController;
use App\Http\Requests\Shop\OrderLookupRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * Guest order lookup with order code + email (M-01).
 *
 * The rules are checked through the redirects and the session; the last tests render the two pages.
 */
class OrderLookupTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private function placeOrder(?User $member = null): Order
    {
        $carts = app(CartService::class);
        $product = $this->makeProduct(['stock' => 10]);
        $cart = $member ? $this->memberCart($member) : $this->guestCart();
        $carts->add($cart, $product->id, 1);
        $total = $carts->summary($cart, $member)['cart']['total'];

        return app(OrderService::class)->place($cart, $this->customer(), Order::PAYMENT_COD, $member, $total);
    }

    private function lookUp(string $code, string $email)
    {
        return $this->from('/order-lookup')->post('/order-lookup', ['order_code' => $code, 'email' => $email]);
    }

    public function test_guest_finds_the_order_with_code_and_email(): void
    {
        $order = $this->placeOrder();

        // Spaces and letter case typed by the customer do not matter.
        $this->lookUp(' '.strtolower($order->code).' ', '  Buyer@VoltCart.TEST ')
            ->assertRedirect(route('order-lookup.show'))
            ->assertSessionHas('looked_up_order_id', $order->id)
            ->assertSessionHasNoErrors();
    }

    public function test_wrong_code_and_wrong_email_get_the_same_message(): void
    {
        $order = $this->placeOrder();

        foreach ([['VC-20000101-0001', 'buyer@voltcart.test'], [$order->code, 'someone.else@voltcart.test']] as [$code, $email]) {
            $this->lookUp($code, $email)
                ->assertRedirect('/order-lookup')
                ->assertSessionHasErrors(['order_code' => OrderLookupController::NOT_FOUND])
                ->assertSessionMissing('looked_up_order_id');
        }
    }

    public function test_member_order_is_not_shown_to_a_visitor(): void
    {
        $member = $this->makeMember();
        $order = $this->placeOrder($member);

        $this->lookUp($order->code, 'buyer@voltcart.test')
            ->assertSessionHasErrors(['order_code' => OrderLookupController::MEMBER_ORDER])
            ->assertSessionMissing('looked_up_order_id');
    }

    public function test_member_looking_up_their_own_order_goes_to_the_order_history(): void
    {
        $member = $this->makeMember();
        $order = $this->placeOrder($member);

        $this->actingAs($member)
            ->lookUp($order->code, 'buyer@voltcart.test')
            ->assertRedirect(route('account.orders.show', $order));
    }

    public function test_too_many_wrong_attempts_are_blocked_even_with_the_right_details(): void
    {
        $order = $this->placeOrder();

        for ($i = 1; $i <= OrderLookupRequest::MAX_ATTEMPTS; $i++) {
            $this->lookUp("VC-20000101-000{$i}", 'buyer@voltcart.test')
                ->assertSessionHasErrors(['order_code' => OrderLookupController::NOT_FOUND]);
        }

        $response = $this->lookUp($order->code, 'buyer@voltcart.test');

        $response->assertSessionHasErrors('order_code')->assertSessionMissing('looked_up_order_id');
        $this->assertStringContainsString('quá nhiều lần', session('errors')->first('order_code'));
    }

    public function test_a_successful_lookup_does_not_reset_the_wrong_attempts(): void
    {
        $order = $this->placeOrder();

        for ($i = 1; $i < OrderLookupRequest::MAX_ATTEMPTS; $i++) {
            $this->lookUp("VC-20000101-000{$i}", 'buyer@voltcart.test');
        }
        $this->lookUp($order->code, 'buyer@voltcart.test')->assertSessionHas('looked_up_order_id');

        // The next wrong attempt is the fifth one, so the form is blocked after it.
        $this->lookUp('VC-20000101-0009', 'buyer@voltcart.test');
        $this->lookUp($order->code, 'buyer@voltcart.test')->assertSessionHasErrors('order_code');
        $this->assertStringContainsString('quá nhiều lần', session('errors')->first('order_code'));
    }

    public function test_form_errors_and_odd_input_do_not_crash(): void
    {
        $this->lookUp('', 'not-an-email')->assertSessionHasErrors(['order_code', 'email']);

        $this->from('/order-lookup')
            ->post('/order-lookup', ['order_code' => ['VC'], 'email' => ['a@b.c']])
            ->assertRedirect('/order-lookup')
            ->assertSessionHasErrors(['order_code', 'email']);
    }

    public function test_result_page_without_a_lookup_goes_back_to_the_form(): void
    {
        $this->get('/order-lookup/result')->assertRedirect(route('order-lookup.create'));
    }

    public function test_form_page_is_shown_and_linked_from_the_footer(): void
    {
        $this->get('/order-lookup')
            ->assertOk()
            ->assertSee('Tra cứu đơn hàng')
            ->assertSee('name="order_code"', false)
            ->assertSee(route('order-lookup.store'));
    }

    public function test_result_page_shows_the_order_once(): void
    {
        $order = $this->placeOrder();

        $this->followingRedirects()
            ->lookUp($order->code, 'buyer@voltcart.test')
            ->assertOk()
            ->assertSee($order->code)
            ->assertSee($order->items->first()->product_name)
            ->assertSee(number_format($order->total(), 0, ',', '.').' ₫');

        // Reloading the result page starts again from the form.
        $this->get('/order-lookup/result')->assertRedirect(route('order-lookup.create'));
    }
}
