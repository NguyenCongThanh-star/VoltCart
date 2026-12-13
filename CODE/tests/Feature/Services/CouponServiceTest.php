<?php

namespace Tests\Feature\Services;

use App\Exceptions\BusinessRuleException;
use App\Services\CouponService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * R-11 to R-13: when a coupon can be used and how much it takes off.
 */
class CouponServiceTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private CouponService $coupons;

    protected function setUp(): void
    {
        parent::setUp();
        $this->coupons = app(CouponService::class);
    }

    public function test_finds_an_active_coupon_ignoring_case_and_spaces(): void
    {
        $coupon = $this->makeCoupon();

        $found = $this->coupons->findUsable('  '.strtolower($coupon->code).' ', 3_000_000);

        $this->assertTrue($found->is($coupon));
    }

    public function test_unknown_or_inactive_code_is_refused(): void
    {
        $inactive = $this->makeCoupon(active: false);

        foreach (['NO-SUCH-CODE', $inactive->code] as $code) {
            try {
                $this->coupons->findUsable($code, 5_000_000);
                $this->fail("Code {$code} should be refused.");
            } catch (BusinessRuleException $e) {
                $this->assertSame('COUPON_INVALID', $e->errorCode);
                $this->assertSame('code', $e->field);
            }
        }
    }

    public function test_subtotal_below_minimum_says_how_much_is_missing(): void
    {
        $coupon = $this->makeCoupon(minimum: 3_000_000);

        try {
            $this->coupons->findUsable($coupon->code, 2_500_000);
            $this->fail('A subtotal below the minimum should be refused.');
        } catch (BusinessRuleException $e) {
            $this->assertSame('COUPON_MIN_NOT_MET', $e->errorCode);
            $this->assertStringContainsString('500.000 ₫', $e->getMessage());
        }
    }

    public function test_subtotal_exactly_at_minimum_is_accepted(): void
    {
        $coupon = $this->makeCoupon(minimum: 3_000_000);

        $this->assertTrue($this->coupons->findUsable($coupon->code, 3_000_000)->is($coupon));
    }

    public function test_is_still_valid_needs_active_coupon_and_minimum(): void
    {
        $coupon = $this->makeCoupon(minimum: 3_000_000);

        $this->assertTrue($this->coupons->isStillValid($coupon, 3_000_000));
        $this->assertFalse($this->coupons->isStillValid($coupon, 2_999_999));

        $coupon->update(['is_active' => false]);
        $this->assertFalse($this->coupons->isStillValid($coupon, 9_000_000));
    }

    public function test_discount_is_never_more_than_the_subtotal(): void
    {
        $coupon = $this->makeCoupon(discount: 200_000, minimum: 0);

        $this->assertSame(200_000, $this->coupons->discountFor($coupon, 1_000_000));
        $this->assertSame(150_000, $this->coupons->discountFor($coupon, 150_000));
    }
}
