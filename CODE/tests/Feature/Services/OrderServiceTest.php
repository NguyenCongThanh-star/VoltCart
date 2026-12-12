<?php

namespace Tests\Feature\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * R-03, R-04, R-07 to R-10, R-14 to R-19: placing orders and changing their status.
 */
class OrderServiceTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private CartService $carts;

    private OrderService $orders;

    protected function setUp(): void
    {
        parent::setUp();
        $this->carts = app(CartService::class);
        $this->orders = app(OrderService::class);
    }

    private function assertRuleBroken(string $code, Closure $action): BusinessRuleException
    {
        try {
            $action();
        } catch (BusinessRuleException $e) {
            $this->assertSame($code, $e->errorCode);

            return $e;
        }

        $this->fail("Expected business rule {$code} to be broken.");
    }

    /**
     * Places the order the way the checkout page does: with the total the customer saw.
     * Pass $seenTotal to send a total read earlier (before something changed).
     */
    private function placeOrder(?Cart $cart, ?User $user = null, string $method = Order::PAYMENT_COD, ?int $seenTotal = null): Order
    {
        $seenTotal ??= $this->carts->summary($cart, $user)['cart']['total'];

        return $this->orders->place($cart, $this->customer(), $method, $user, $seenTotal);
    }

    private function placedOrder(string $status = Order::STATUS_PENDING, int $quantity = 2): array
    {
        $product = $this->makeProduct(['stock' => 10]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, $quantity);
        $order = $this->placeOrder($cart);

        if ($status !== Order::STATUS_PENDING) {
            $order->forceFill(['status' => $status])->save();
        }

        return [$order, $product];
    }

    // --- Placing an order ---------------------------------------------------

    public function test_guest_order_copies_prices_takes_stock_and_clears_the_cart(): void
    {
        $laptop = $this->makeProduct(['guest_price' => 2_000_000, 'stock' => 5]);
        $mouse = $this->makeProduct(['guest_price' => 500_000, 'stock' => 3]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $laptop->id, 2);
        $this->carts->add($cart, $mouse->id, 1);

        $order = $this->placeOrder($cart);

        $this->assertSame(Order::STATUS_PENDING, $order->status);               // R-16
        $this->assertNull($order->user_id);                                     // R-20
        $this->assertMatchesRegularExpression('/^VC-\d{8}-\d{4}$/', $order->code);
        $this->assertSame('buyer@voltcart.test', $order->customer_email);
        $this->assertSame(OrderService::SHIPPING_FEE, $order->shipping_fee);    // R-14
        $this->assertSame(4_500_000, $order->subtotal());
        $this->assertSame(4_500_000 + OrderService::SHIPPING_FEE, $order->total()); // R-15

        $line = $order->items->firstWhere('product_id', $laptop->id);
        $this->assertSame($laptop->name, $line->product_name);                  // R-04
        $this->assertSame(2_000_000, $line->unit_price);

        $this->assertSame(3, $laptop->fresh()->stock);                          // R-08
        $this->assertSame(2, $mouse->fresh()->stock);
        $this->assertNull(Cart::find($cart->id));
    }

    public function test_member_pays_member_price_and_gets_the_coupon_discount(): void
    {
        $member = $this->makeMember();
        $product = $this->makeProduct(['guest_price' => 2_000_000, 'member_price' => 1_800_000]);
        $coupon = $this->makeCoupon(discount: 200_000, minimum: 3_000_000);
        $cart = $this->memberCart($member);
        $this->carts->add($cart, $product->id, 2);
        $this->carts->applyCoupon($cart, $coupon->code, $member);

        $order = $this->placeOrder($cart->fresh(), $member, Order::PAYMENT_BANK_TRANSFER);

        $this->assertSame($member->id, $order->user_id);
        $this->assertSame(1_800_000, $order->items->first()->unit_price);       // R-02
        $this->assertSame($coupon->id, $order->coupon_id);
        $this->assertSame(200_000, $order->discount);
        $this->assertSame(3_600_000 - 200_000 + OrderService::SHIPPING_FEE, $order->total());
    }

    public function test_price_change_seen_by_the_customer_uses_the_new_price(): void
    {
        $product = $this->makeProduct(['guest_price' => 2_000_000]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);

        $product->update(['guest_price' => 2_500_000]);
        $order = $this->placeOrder($cart);                                       // checkout page opened after the change

        $this->assertSame(2_500_000, $order->items->first()->unit_price);       // R-03
    }

    public function test_price_change_after_the_checkout_page_opened_is_refused(): void
    {
        $product = $this->makeProduct(['guest_price' => 2_000_000, 'stock' => 5]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);
        $seenTotal = $this->carts->summary($cart, null)['cart']['total'];
        $ordersBefore = Order::count();

        $product->update(['guest_price' => 2_500_000]);                         // admin changes the price meanwhile

        $this->assertRuleBroken('PRICES_CHANGED', fn () => $this->placeOrder($cart, seenTotal: $seenTotal));
        $this->assertSame($ordersBefore, Order::count());
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertNotNull(Cart::find($cart->id));
    }

    public function test_second_click_on_place_order_is_refused(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);
        $seenTotal = $this->carts->summary($cart, null)['cart']['total'];

        $this->placeOrder($cart, seenTotal: $seenTotal);
        $ordersAfterFirst = Order::count();

        $this->assertRuleBroken('CART_EMPTY', fn () => $this->placeOrder($cart, seenTotal: $seenTotal));
        $this->assertSame($ordersAfterFirst, Order::count());
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_order_keeps_its_price_after_the_product_changes(): void
    {
        [$order, $product] = $this->placedOrder();
        $price = $order->items->first()->unit_price;

        $product->update(['guest_price' => 9_999_999, 'name' => 'Renamed']);
        $line = $order->fresh('items')->items->first();

        $this->assertSame($price, $line->unit_price);                           // R-04
        $this->assertNotSame('Renamed', $line->product_name);
    }

    public function test_codes_of_the_same_day_go_up_by_one(): void
    {
        [$first] = $this->placedOrder();
        [$second] = $this->placedOrder();

        $this->assertSame(substr($first->code, 0, 12), substr($second->code, 0, 12));
        $this->assertSame((int) substr($first->code, -4) + 1, (int) substr($second->code, -4));
    }

    public function test_empty_or_missing_cart_is_refused(): void
    {
        $this->assertRuleBroken('CART_EMPTY', fn () => $this->placeOrder(null));
        $this->assertRuleBroken('CART_EMPTY', fn () => $this->placeOrder($this->guestCart()));
    }

    public function test_cart_with_a_problem_is_refused_and_nothing_changes(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 4);
        $product->update(['stock' => 2]);
        $ordersBefore = Order::count();

        $this->assertRuleBroken('CART_HAS_PROBLEMS', fn () => $this->placeOrder($cart));

        $this->assertSame($ordersBefore, Order::count());
        $this->assertSame(2, $product->fresh()->stock);
        $this->assertNotNull(Cart::find($cart->id));
    }

    public function test_coupon_no_longer_valid_stops_the_order_and_is_removed(): void
    {
        $product = $this->makeProduct(['guest_price' => 4_000_000]);
        $coupon = $this->makeCoupon(minimum: 3_000_000);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);
        $this->carts->applyCoupon($cart, $coupon->code, null);
        $seenTotal = $this->carts->summary($cart->fresh(), null)['cart']['total'];
        $coupon->update(['is_active' => false]);
        $ordersBefore = Order::count();

        $this->assertRuleBroken('COUPON_REMOVED', fn () => $this->placeOrder($cart->fresh(), seenTotal: $seenTotal));

        $this->assertSame($ordersBefore, Order::count());
        $this->assertNull($cart->fresh()->coupon_id, 'The customer must see the new total before ordering.');
    }

    // --- Changing the status ------------------------------------------------

    public function test_allowed_next_statuses_follow_the_state_diagram(): void
    {
        $order = new Order(['status' => Order::STATUS_PENDING]);
        $expected = [
            Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_CANCELLED],
            Order::STATUS_CONFIRMED => [Order::STATUS_SHIPPING, Order::STATUS_CANCELLED],
            Order::STATUS_SHIPPING => [Order::STATUS_COMPLETED],
            Order::STATUS_COMPLETED => [],
            Order::STATUS_CANCELLED => [],
        ];

        foreach ($expected as $status => $next) {
            $order->status = $status;
            $this->assertSame($next, $this->orders->allowedNextStatuses($order), "From {$status}");
        }
    }

    public function test_full_happy_path_to_completed(): void
    {
        [$order, $product] = $this->placedOrder();
        $stock = $product->fresh()->stock;

        foreach ([Order::STATUS_CONFIRMED, Order::STATUS_SHIPPING, Order::STATUS_COMPLETED] as $status) {
            $order = $this->orders->changeStatus($order, $status);
            $this->assertSame($status, $order->fresh()->status);
        }

        $this->assertSame($stock, $product->fresh()->stock, 'Only cancelling touches the stock.');
    }

    public function test_cancelling_from_pending_or_confirmed_puts_stock_back(): void
    {
        foreach ([Order::STATUS_PENDING, Order::STATUS_CONFIRMED] as $from) {
            [$order, $product] = $this->placedOrder($from, 3);
            $this->assertSame(7, $product->fresh()->stock);

            $this->orders->changeStatus($order, Order::STATUS_CANCELLED);

            $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
            $this->assertSame(10, $product->fresh()->stock, "Stock back after cancelling from {$from}");    // R-09
        }
    }

    public function test_forbidden_steps_are_refused_and_change_nothing(): void
    {
        $cases = [
            [Order::STATUS_PENDING, Order::STATUS_SHIPPING],      // skipping a step
            [Order::STATUS_PENDING, Order::STATUS_COMPLETED],
            [Order::STATUS_SHIPPING, Order::STATUS_CANCELLED],    // R-18
            [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],   // R-19
            [Order::STATUS_CANCELLED, Order::STATUS_PENDING],
            [Order::STATUS_CONFIRMED, Order::STATUS_PENDING],     // going back
        ];

        foreach ($cases as [$from, $to]) {
            [$order, $product] = $this->placedOrder($from);
            $stock = $product->fresh()->stock;

            $e = $this->assertRuleBroken('INVALID_STATUS_CHANGE', fn () => $this->orders->changeStatus($order, $to));

            $this->assertSame('status', $e->field);
            $this->assertSame($from, $order->fresh()->status, "{$from} -> {$to}");
            $this->assertSame($stock, $product->fresh()->stock);
        }
    }

    public function test_cancelling_twice_does_not_put_stock_back_twice(): void
    {
        [$order, $product] = $this->placedOrder(quantity: 2);
        $stale = Order::find($order->id); // a second admin page opened before the first click

        $this->orders->changeStatus($order, Order::STATUS_CANCELLED);
        $this->assertRuleBroken('INVALID_STATUS_CHANGE', fn () => $this->orders->changeStatus($stale, Order::STATUS_CANCELLED));

        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_hidden_product_after_ordering_still_comes_back_on_cancel(): void
    {
        [$order, $product] = $this->placedOrder(quantity: 1);
        $product->update(['status' => Product::STATUS_HIDDEN]);

        $this->orders->changeStatus($order, Order::STATUS_CANCELLED);

        $this->assertSame(10, $product->fresh()->stock);
    }
}
