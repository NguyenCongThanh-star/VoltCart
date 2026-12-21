<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountProfileAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    private function createMember(string $email, string $name = 'Test Member'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => 'Tst#Member2026!',
            'phone' => '0901112223',
            'address' => '100 Đường Test, Quận 1, TP.HCM',
        ]);
    }

    private function createSampleProduct(): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'test-laptops'],
            ['name' => 'Test Laptops', 'sort_order' => 99, 'is_active' => true]
        );
        $brand = Brand::firstOrCreate(
            ['slug' => 'test-brand'],
            ['name' => 'Test Brand']
        );

        return Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Laptop 16GB',
            'slug' => 'test-laptop-' . uniqid(),
            'ram_gb' => 16,
            'storage_gb' => 512,
            'guest_price' => 20000000,
            'member_price' => 19000000,
            'stock' => 10,
            'status' => Product::STATUS_ACTIVE,
        ]);
    }

    private function createOrder(?User $user, Product $product, string $code, string $status): Order
    {
        $order = Order::create([
            'code' => $code,
            'user_id' => $user?->id,
            'coupon_id' => null,
            'customer_name' => $user ? $user->name : 'Guest Buyer',
            'customer_email' => $user ? $user->email : 'guest@example.com',
            'customer_phone' => '0909998887',
            'shipping_address' => '50 Lê Lợi, Quận 1, TP.HCM',
            'payment_method' => Order::PAYMENT_COD,
            'discount' => 0,
            'shipping_fee' => OrderService::SHIPPING_FEE,
            'status' => $status,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $user ? $product->member_price : $product->guest_price,
            'quantity' => 1,
        ]);

        return $order;
    }

    public function test_guest_is_redirected_from_profile_and_orders(): void
    {
        $this->get('/account/profile')->assertRedirect('/login');
        $this->put('/account/profile', ['name' => 'Guest'])->assertRedirect('/login');
        $this->get('/account/orders')->assertRedirect('/login');
    }

    public function test_member_can_view_and_update_profile(): void
    {
        $user = $this->createMember('qa.profile.one@example.com', 'Member One');

        $this->actingAs($user)
            ->get('/account/profile')
            ->assertOk()
            ->assertSee($user->email);

        $this->actingAs($user)
            ->put('/account/profile', [
                'name' => 'Member One Updated',
                'email' => 'qa.profile.renamed@example.com',
                'phone' => '0900 000 001',
                'address' => '123 Nguyễn Văn Cừ, Quận 5, TP.HCM',
                'current_password' => 'Tst#Member2026!',
            ])
            ->assertRedirect('/account/profile')
            ->assertSessionHas('status');

        $user->refresh();
        $this->assertSame('Member One Updated', $user->name);
        $this->assertSame('qa.profile.renamed@example.com', $user->email);
        $this->assertSame('0900000001', $user->phone);
        $this->assertSame('123 Nguyễn Văn Cừ, Quận 5, TP.HCM', $user->address);
    }

    public function test_changing_email_needs_the_current_password(): void
    {
        $user = $this->createMember('qa.profile.pw@example.com');

        // Same email: no password needed.
        $this->actingAs($user)
            ->put('/account/profile', ['name' => 'Renamed', 'email' => 'qa.profile.pw@example.com'])
            ->assertSessionHasNoErrors();

        // New email without, or with a wrong, current password: refused.
        $this->actingAs($user)
            ->put('/account/profile', ['name' => 'Renamed', 'email' => 'qa.profile.new@example.com'])
            ->assertSessionHasErrors('current_password');
        $this->actingAs($user)
            ->put('/account/profile', ['name' => 'Renamed', 'email' => 'qa.profile.new@example.com', 'current_password' => 'Wrong#Pass2026!'])
            ->assertSessionHasErrors('current_password');

        $this->assertSame('qa.profile.pw@example.com', $user->fresh()->email);
    }

    public function test_profile_update_validates_duplicate_email_and_bad_phone(): void
    {
        $userA = $this->createMember('qa.dup.a@example.com', 'User A');
        $this->createMember('qa.dup.b@example.com', 'User B');

        $this->actingAs($userA)
            ->put('/account/profile', [
                'name' => 'User A',
                'email' => 'qa.dup.b@example.com',
                'phone' => '12345',
            ])
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_member_sees_only_own_orders_supports_status_filter_and_blocks_others(): void
    {
        $memberA = $this->createMember('qa.order.a@example.com', 'Buyer A');
        $memberB = $this->createMember('qa.order.b@example.com', 'Buyer B');
        $product = $this->createSampleProduct();

        $ownCompleted = $this->createOrder($memberA, $product, 'VC-20990101-0001', Order::STATUS_COMPLETED);
        $ownPending = $this->createOrder($memberA, $product, 'VC-20990101-0002', Order::STATUS_PENDING);
        $otherOrder = $this->createOrder($memberB, $product, 'VC-20990101-0003', Order::STATUS_COMPLETED);
        $guestOrder = $this->createOrder(null, $product, 'VC-20990101-0004', Order::STATUS_PENDING);

        // Order list displays own orders and excludes other members' and guest orders (R-25).
        $this->actingAs($memberA)
            ->get('/account/orders')
            ->assertOk()
            ->assertSee($ownCompleted->code)
            ->assertSee($ownPending->code)
            ->assertDontSee($otherOrder->code)
            ->assertDontSee($guestOrder->code);

        // Status filter returns only matching status.
        $this->actingAs($memberA)
            ->get('/account/orders?status=completed')
            ->assertOk()
            ->assertSee($ownCompleted->code)
            ->assertDontSee($ownPending->code);

        // Detail page works for own order, returns 403 for other member or guest order.
        $this->actingAs($memberA)
            ->get('/account/orders/' . $ownCompleted->id)
            ->assertOk()
            ->assertSee($ownCompleted->code);

        $this->actingAs($memberA)
            ->get('/account/orders/' . $otherOrder->id)
            ->assertForbidden();

        $this->actingAs($memberA)
            ->get('/account/orders/' . $guestOrder->id)
            ->assertForbidden();
    }

    public function test_member_sees_what_they_ordered_and_how_far_the_order_is(): void
    {
        $member = $this->createMember('qa.track@example.com');
        $product = $this->createSampleProduct();
        $order = $this->createOrder($member, $product, 'VC-20990101-0005', Order::STATUS_SHIPPING);
        $order->items()->create(['product_id' => $this->createSampleProduct()->id, 'product_name' => 'Test Mouse', 'unit_price' => 500000, 'quantity' => 2]);

        // The header links to the order list, and the list names every product of the order.
        $this->actingAs($member)->get('/')->assertSee(route('account.orders.index'));
        $this->get('/account/orders')->assertSee('Test Laptop 16GB')->assertSee('Test Mouse');

        // Steps already passed carry a tick: 2 while shipping, all 4 once completed, no steps when cancelled.
        foreach ([Order::STATUS_SHIPPING => 2, Order::STATUS_COMPLETED => 4, Order::STATUS_CANCELLED => 0] as $status => $ticks) {
            $order->update(['status' => $status]);
            $html = $this->get("/account/orders/{$order->id}")->assertOk()->getContent();
            $this->assertSame($ticks, substr_count($html, '✓'), $status);
            $this->assertSame($status !== Order::STATUS_CANCELLED, str_contains($html, 'Tiến trình giao hàng'), $status);
        }
    }
}
