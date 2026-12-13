<?php

namespace Tests\Feature\Http;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ReportService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\Support\CreatesShopData;
use Tests\TestCase;

/**
 * Admin dashboard (Q-02), revenue report (Q-11) and low stock (M-03).
 * Rule: revenue counts completed orders only; amount = subtotal - discount + shipping fee.
 */
class AdminReportsTest extends TestCase
{
    use CreatesShopData;
    use RefreshDatabase;

    private User $admin;

    private ?Product $laptop = null;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-13 10:00:00');
        $this->admin = $this->makeMember(['email' => 'boss@voltcart.test'], role: User::ROLE_ADMIN);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** One order of 2 × 1,000,000 with the given discount and shipping fee, placed at $when. */
    private function order(string $status, string $when, int $discount = 0, int $shipping = 30_000): Order
    {
        $order = Order::create($this->customer() + [
            'code' => 'VC-T-'.Str::upper(Str::random(8)),
            'payment_method' => Order::PAYMENT_COD,
            'coupon_id' => $discount > 0 ? $this->makeCoupon($discount, 0)->id : null, // a discount needs a coupon (DB check)
            'discount' => $discount,
            'shipping_fee' => $shipping,
            'status' => $status,
        ]);
        $order->forceFill(['created_at' => $when])->save();
        $this->laptop ??= $this->makeProduct(['stock' => 50]);
        $order->items()->create(['product_id' => $this->laptop->id, 'product_name' => 'Test laptop', 'unit_price' => 1_000_000, 'quantity' => 2]);

        return $order;
    }

    public function test_revenue_counts_completed_orders_only(): void
    {
        $this->order(Order::STATUS_COMPLETED, '2026-12-12 09:00', discount: 200_000);   // 1,830,000
        $this->order(Order::STATUS_COMPLETED, '2026-12-12 15:00', shipping: 0);         // 2,000,000
        $this->order(Order::STATUS_COMPLETED, '2026-12-10 08:00');                      // 2,030,000
        foreach ([Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_SHIPPING, Order::STATUS_CANCELLED] as $status) {
            $this->order($status, '2026-12-12 10:00');
        }

        $reports = app(ReportService::class);
        $summary = $reports->summary();
        $this->assertSame(7, $summary['orders']);
        $this->assertSame(5_860_000, $summary['revenue']);
        $this->assertSame(1, $summary['pending_orders']);

        $days = $reports->revenueByDay(CarbonImmutable::parse('2026-12-10'), CarbonImmutable::parse('2026-12-12'));
        $this->assertSame([
            ['date' => '2026-12-10', 'label' => '10/12/2026', 'orders' => 1, 'revenue' => 2_030_000],
            ['date' => '2026-12-11', 'label' => '11/12/2026', 'orders' => 0, 'revenue' => 0],
            ['date' => '2026-12-12', 'label' => '12/12/2026', 'orders' => 2, 'revenue' => 3_830_000],
        ], $days);
    }

    public function test_dashboard_shows_the_totals(): void
    {
        $this->order(Order::STATUS_COMPLETED, '2026-12-13 08:00');
        $this->makeProduct(['stock' => 2, 'name' => 'Almost gone laptop']);

        $this->actingAs($this->admin)->get('/admin')
            ->assertOk()
            ->assertViewHas('summary', fn ($s) => $s['revenue'] === 2_030_000 && $s['orders'] === 1)
            ->assertSee('2.030.000 ₫')
            ->assertSee('Chỉ tính đơn đã hoàn thành')
            ->assertSee('Almost gone laptop')
            ->assertSee(route('admin.reports.revenue'));
    }

    public function test_revenue_report_uses_the_chosen_dates(): void
    {
        $this->order(Order::STATUS_COMPLETED, '2026-12-01 12:00');
        $this->order(Order::STATUS_COMPLETED, '2026-11-20 12:00');

        $this->actingAs($this->admin)->get('/admin/reports/revenue?from=2026-12-01&to=2026-12-05')
            ->assertOk()
            ->assertViewHas('totalOrders', 1)
            ->assertViewHas('totalRevenue', 2_030_000)
            ->assertViewHas('days', fn ($days) => count($days) === 5)
            ->assertSee('01/12/2026 – 05/12/2026');

        // No dates: the last 30 days up to today, so both orders.
        $this->actingAs($this->admin)->get('/admin/reports/revenue')
            ->assertOk()
            ->assertViewHas('totalOrders', 2)
            ->assertViewHas('days', fn ($days) => count($days) === 30 && end($days)['date'] === '2026-12-13');
    }

    public function test_revenue_can_be_grouped_by_week_and_month(): void
    {
        $this->order(Order::STATUS_COMPLETED, '2026-11-30 12:00'); // Monday, week of 30/11
        $this->order(Order::STATUS_COMPLETED, '2026-12-06 12:00'); // Sunday, same week
        $this->order(Order::STATUS_COMPLETED, '2026-12-07 12:00'); // Monday, next week

        $this->actingAs($this->admin)->get('/admin/reports/revenue?from=2026-11-30&to=2026-12-13&group=week')
            ->assertOk()
            ->assertViewHas('days', fn ($rows) => array_column($rows, 'orders') === [2, 1]
                && $rows[0]['label'] === '30/11 – 06/12/2026')
            ->assertViewHas('totalRevenue', 3 * 2_030_000);

        $this->get('/admin/reports/revenue?from=2026-11-30&to=2026-12-13&group=month')
            ->assertOk()
            ->assertViewHas('days', fn ($rows) => array_column($rows, 'label') === ['Tháng 11/2026', 'Tháng 12/2026']
                && array_column($rows, 'orders') === [1, 2]);

        $this->get('/admin/reports/revenue?group=year')->assertSessionHasErrors('group');
    }

    public function test_revenue_report_refuses_bad_dates(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/reports/revenue?from=2026-12-05&to=2026-12-01')->assertSessionHasErrors('to');
        $this->get('/admin/reports/revenue?from=13/12/2026')->assertSessionHasErrors('from');
        $this->get('/admin/reports/revenue?from=2027-01-01')->assertSessionHasErrors('from');
        $this->get('/admin/reports/revenue?from=2024-01-01&to=2026-12-01')->assertSessionHasErrors('to');
    }

    public function test_low_stock_lists_active_products_at_or_below_the_limit(): void
    {
        $this->makeProduct(['name' => 'Out of stock', 'stock' => 0]);
        $this->makeProduct(['name' => 'Five left', 'stock' => ReportService::LOW_STOCK_LIMIT]);
        $this->makeProduct(['name' => 'Plenty', 'stock' => 50]);
        $this->makeProduct(['name' => 'Hidden one', 'stock' => 1, 'status' => Product::STATUS_HIDDEN]);

        $this->actingAs($this->admin)->get('/admin/reports/low-stock')
            ->assertOk()
            ->assertSeeInOrder(['Out of stock', 'Five left'])
            ->assertSee('Hết hàng')
            ->assertDontSee('Plenty')
            ->assertDontSee('Hidden one');
    }

    public function test_reports_are_for_administrators_only(): void
    {
        $member = $this->makeMember();
        foreach (['/admin/reports/revenue', '/admin/reports/low-stock'] as $url) {
            $this->actingAs($member)->get($url)->assertForbidden();
        }
    }
}
