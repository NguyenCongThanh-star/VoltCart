<?php

namespace Tests\Feature\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Cart;
use App\Models\Product;
use App\Services\CartService;
use App\Services\OrderService;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * R-02/R-03, R-05, R-06, R-11 to R-15 and R-31: the cart and its totals.
 */
class CartServiceTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private CartService $carts;

    protected function setUp(): void
    {
        parent::setUp();
        $this->carts = app(CartService::class);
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

    // --- Adding and changing ------------------------------------------------

    public function test_adding_the_same_product_twice_adds_up_the_quantity(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $cart = $this->guestCart();

        $this->carts->add($cart, $product->id, 2);
        $this->carts->add($cart, $product->id, 1);

        $this->assertSame(1, $cart->items()->count());
        $this->assertSame(3, $cart->items()->first()->quantity);
    }

    public function test_cannot_add_more_than_the_stock(): void
    {
        $product = $this->makeProduct(['stock' => 3]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 2);

        $e = $this->assertRuleBroken('NOT_ENOUGH_STOCK', fn () => $this->carts->add($cart, $product->id, 2));

        $this->assertSame('quantity', $e->field);
        $this->assertSame(2, $cart->items()->first()->quantity, 'The cart must stay unchanged.');
    }

    public function test_hidden_out_of_stock_or_missing_products_cannot_be_added(): void
    {
        $hidden = $this->makeProduct(['status' => Product::STATUS_HIDDEN]);
        $empty = $this->makeProduct(['stock' => 0]);
        $cart = $this->guestCart();

        foreach ([$hidden->id, $empty->id, 999_999_999] as $productId) {
            $this->assertRuleBroken('PRODUCT_UNAVAILABLE', fn () => $this->carts->add($cart, $productId, 1));
        }

        $this->assertSame(0, $cart->items()->count());
    }

    public function test_update_sets_the_quantity_and_checks_the_stock(): void
    {
        $product = $this->makeProduct(['stock' => 4]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);

        $this->carts->update($cart, $product->id, 4);
        $this->assertSame(4, $cart->items()->first()->quantity);

        $this->assertRuleBroken('NOT_ENOUGH_STOCK', fn () => $this->carts->update($cart, $product->id, 5));
        $this->assertSame(4, $cart->items()->first()->quantity);
    }

    public function test_update_or_remove_a_product_not_in_the_cart(): void
    {
        $product = $this->makeProduct();
        $cart = $this->guestCart();

        $e = $this->assertRuleBroken('NOT_IN_CART', fn () => $this->carts->update($cart, $product->id, 1));
        $this->assertSame(404, $e->status);

        $this->assertRuleBroken('NOT_IN_CART', fn () => $this->carts->remove($cart, $product->id));
    }

    public function test_remove_deletes_the_line(): void
    {
        $product = $this->makeProduct();
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 2);

        $this->carts->remove($cart, $product->id);

        $this->assertSame(0, $cart->items()->count());
    }

    // --- Totals ---------------------------------------------------------------

    public function test_guest_and_member_see_their_own_price(): void
    {
        $product = $this->makeProduct(['guest_price' => 2_000_000, 'member_price' => 1_800_000]);
        $member = $this->makeMember();

        $guestCart = $this->guestCart();
        $this->carts->add($guestCart, $product->id, 2);
        $memberCart = $this->memberCart($member);
        $this->carts->add($memberCart, $product->id, 2);

        $guest = $this->carts->summary($guestCart, null)['cart'];
        $mine = $this->carts->summary($memberCart, $member)['cart'];

        $this->assertSame('guest', $guest['price_type']);
        $this->assertSame(4_000_000, $guest['subtotal']);
        $this->assertSame('member', $mine['price_type']);
        $this->assertSame(3_600_000, $mine['subtotal']);
    }

    public function test_totals_follow_the_formula(): void
    {
        $product = $this->makeProduct(['guest_price' => 1_500_000]);
        $coupon = $this->makeCoupon(discount: 200_000, minimum: 3_000_000);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 2);
        $this->carts->applyCoupon($cart, $coupon->code, null);

        $summary = $this->carts->summary($cart->fresh(), null)['cart'];

        $this->assertSame(2, $summary['count']);
        $this->assertSame(3_000_000, $summary['subtotal']);
        $this->assertSame(200_000, $summary['discount']);
        $this->assertSame(OrderService::SHIPPING_FEE, $summary['shipping_fee']);
        $this->assertSame(3_000_000 - 200_000 + OrderService::SHIPPING_FEE, $summary['total']);
        $this->assertSame($coupon->code, $summary['coupon']['code']);
        $this->assertTrue($summary['can_checkout']);
    }

    public function test_empty_cart_has_no_shipping_fee_and_cannot_check_out(): void
    {
        foreach ([null, $this->guestCart()] as $cart) {
            $summary = $this->carts->summary($cart, null)['cart'];

            $this->assertSame(0, $summary['total']);
            $this->assertSame(0, $summary['shipping_fee']);
            $this->assertFalse($summary['can_checkout']);
        }
    }

    public function test_lines_with_a_problem_are_shown_but_not_paid_for(): void
    {
        $ok = $this->makeProduct(['guest_price' => 1_000_000, 'stock' => 5]);
        $hidden = $this->makeProduct(['stock' => 5]);
        $soldOut = $this->makeProduct(['stock' => 5]);
        $tooMany = $this->makeProduct(['stock' => 5]);
        $cart = $this->guestCart();
        foreach ([$ok, $hidden, $soldOut, $tooMany] as $product) {
            $this->carts->add($cart, $product->id, 3);
        }

        // The admin changes things after the products were added.
        $hidden->update(['status' => Product::STATUS_HIDDEN]);
        $soldOut->update(['stock' => 0]);
        $tooMany->update(['stock' => 2]);

        $summary = $this->carts->summary($cart, null)['cart'];
        $problems = array_column($summary['items'], 'problem', 'product_id');

        $this->assertNull($problems[$ok->id]);
        $this->assertSame(CartService::PROBLEM_UNAVAILABLE, $problems[$hidden->id]);
        $this->assertSame(CartService::PROBLEM_OUT_OF_STOCK, $problems[$soldOut->id]);
        $this->assertSame(CartService::PROBLEM_NOT_ENOUGH, $problems[$tooMany->id]);
        $this->assertSame(12, $summary['count']);
        $this->assertSame(3_000_000, $summary['subtotal'], 'Only the line without a problem is counted.');
        $this->assertFalse($summary['can_checkout']);
    }

    public function test_product_of_a_switched_off_category_cannot_be_bought(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);

        $product->category->update(['is_active' => false]);

        $this->assertRuleBroken('PRODUCT_UNAVAILABLE', fn () => $this->carts->add($cart, $product->id, 1));
        $summary = $this->carts->summary($cart, null)['cart'];
        $this->assertSame(CartService::PROBLEM_UNAVAILABLE, $summary['items'][0]['problem']);
        $this->assertFalse($summary['can_checkout']);
    }

    // --- Coupons ------------------------------------------------------------

    public function test_apply_coupon_below_minimum_keeps_the_cart_without_coupon(): void
    {
        $product = $this->makeProduct(['guest_price' => 1_000_000]);
        $coupon = $this->makeCoupon(minimum: 3_000_000);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);

        $this->assertRuleBroken('COUPON_MIN_NOT_MET', fn () => $this->carts->applyCoupon($cart, $coupon->code, null));

        $this->assertNull($cart->fresh()->coupon_id);
    }

    public function test_a_new_coupon_replaces_the_old_one(): void
    {
        $product = $this->makeProduct(['guest_price' => 2_000_000]);
        $first = $this->makeCoupon(minimum: 0);
        $second = $this->makeCoupon(minimum: 0);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);

        $this->carts->applyCoupon($cart, $first->code, null);
        $this->carts->applyCoupon($cart, $second->code, null);

        $this->assertSame($second->id, $cart->fresh()->coupon_id);

        $this->carts->removeCoupon($cart);
        $this->assertNull($cart->fresh()->coupon_id);
    }

    public function test_coupon_is_removed_with_a_notice_when_subtotal_drops(): void
    {
        $product = $this->makeProduct(['guest_price' => 1_000_000, 'stock' => 5]);
        $coupon = $this->makeCoupon(minimum: 3_000_000);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 3);
        $this->carts->applyCoupon($cart, $coupon->code, null);

        $this->carts->update($cart, $product->id, 2);
        $result = $this->carts->summary($cart->fresh(), null);

        $this->assertSame('COUPON_REMOVED', $result['notices'][0]['code']);
        $this->assertNull($result['cart']['coupon']);
        $this->assertSame(0, $result['cart']['discount']);
        $this->assertNull($cart->fresh()->coupon_id, 'The removal is saved.');
    }

    public function test_coupon_switched_off_by_admin_is_removed(): void
    {
        $product = $this->makeProduct(['guest_price' => 4_000_000]);
        $coupon = $this->makeCoupon(minimum: 3_000_000);
        $cart = $this->guestCart();
        $this->carts->add($cart, $product->id, 1);
        $this->carts->applyCoupon($cart, $coupon->code, null);

        $coupon->update(['is_active' => false]);
        $result = $this->carts->summary($cart->fresh(), null);

        $this->assertSame('COUPON_REMOVED', $result['notices'][0]['code']);
        $this->assertStringContainsString('không còn hiệu lực', $result['notices'][0]['message']);
        $this->assertNull($result['cart']['coupon']);
        $this->assertNull($cart->fresh()->coupon_id);
    }

    // --- Guest cart merge on login (R-31) -----------------------------------

    public function test_guest_cart_becomes_the_member_cart_when_member_has_none(): void
    {
        $product = $this->makeProduct();
        $member = $this->makeMember();
        $guest = $this->guestCart('guest-session-a');
        $this->carts->add($guest, $product->id, 2);

        $this->assertTrue($this->carts->mergeGuestCart('guest-session-a', $member));

        $cart = $this->carts->find($member, 'another-session');
        $this->assertSame($guest->id, $cart->id);
        $this->assertNull($cart->session_id);
        $this->assertSame(2, $this->carts->count($member, 'another-session'));
    }

    public function test_merge_adds_quantities_capped_at_stock_and_keeps_member_coupon(): void
    {
        $shared = $this->makeProduct(['stock' => 4]);
        $guestOnly = $this->makeProduct(['stock' => 10]);
        $member = $this->makeMember();
        $memberCoupon = $this->makeCoupon(minimum: 0);
        $guestCoupon = $this->makeCoupon(minimum: 0);

        $mine = $this->memberCart($member);
        $this->carts->add($mine, $shared->id, 3);
        $mine->update(['coupon_id' => $memberCoupon->id]);

        $guest = $this->guestCart('guest-session-b');
        $this->carts->add($guest, $shared->id, 3);
        $this->carts->add($guest, $guestOnly->id, 2);
        $guest->update(['coupon_id' => $guestCoupon->id]);

        $this->assertTrue($this->carts->mergeGuestCart('guest-session-b', $member));

        $quantities = $mine->items()->pluck('quantity', 'product_id');
        $this->assertSame(4, $quantities[$shared->id], '3 + 3 is capped at the stock of 4.');
        $this->assertSame(2, $quantities[$guestOnly->id]);
        $this->assertSame($memberCoupon->id, $mine->fresh()->coupon_id);
        $this->assertNull(Cart::find($guest->id), 'The guest cart is deleted.');
    }

    public function test_merge_takes_the_guest_coupon_when_member_has_none(): void
    {
        $product = $this->makeProduct();
        $member = $this->makeMember();
        $coupon = $this->makeCoupon(minimum: 0);
        $mine = $this->memberCart($member);
        $this->carts->add($mine, $product->id, 1);
        $guest = $this->guestCart('guest-session-c');
        $this->carts->add($guest, $product->id, 1);
        $guest->update(['coupon_id' => $coupon->id]);

        $this->carts->mergeGuestCart('guest-session-c', $member);

        $this->assertSame($coupon->id, $mine->fresh()->coupon_id);
    }

    public function test_nothing_to_merge_returns_false(): void
    {
        $member = $this->makeMember();
        $empty = $this->guestCart('guest-session-d');

        $this->assertFalse($this->carts->mergeGuestCart('no-such-session', $member));
        $this->assertFalse($this->carts->mergeGuestCart('guest-session-d', $member));
        $this->assertNull(Cart::find($empty->id), 'An empty guest cart is cleaned up.');
    }
}
