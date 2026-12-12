<?php

namespace Tests\Support;

use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Small builders for test data, so each test only states what matters to it.
 * Every name, slug, email and coupon code gets a random suffix, so the tests
 * do not clash with the seeded data in the test database.
 */
trait CreatesShopData
{
    protected function makeProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'test-service-laptops'],
            ['name' => 'Test Service Laptops', 'sort_order' => 99, 'is_active' => true],
        );
        $brand = Brand::firstOrCreate(
            ['slug' => 'test-service-brand'],
            ['name' => 'Test Service Brand'],
        );

        $suffix = Str::lower(Str::random(8));

        return Product::create($overrides + [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Laptop '.$suffix,
            'slug' => 'test-laptop-'.$suffix,
            'ram_gb' => 16,
            'storage_gb' => 512,
            'guest_price' => 2_000_000,
            'member_price' => 1_800_000,
            'stock' => 10,
            'status' => Product::STATUS_ACTIVE,
        ]);
    }

    protected function makeMember(array $overrides = [], string $status = User::STATUS_ACTIVE, string $role = User::ROLE_CUSTOMER): User
    {
        $user = User::create($overrides + [
            'name' => 'Test Member',
            'email' => 'member-'.Str::lower(Str::random(8)).'@voltcart.test',
            'password' => 'Tst#Member2026!',
            'phone' => '0901112223',
            'address' => '1 Test Street, District 1, HCMC',
        ]);

        // role and status are not fillable on purpose (R-22), so set them directly.
        $user->forceFill(['status' => $status, 'role' => $role])->save();

        return $user;
    }

    protected function makeCoupon(int $discount = 200_000, int $minimum = 3_000_000, bool $active = true): Coupon
    {
        return Coupon::create([
            'code' => 'TEST'.Str::upper(Str::random(6)),
            'discount_amount' => $discount,
            'min_order_amount' => $minimum,
            'is_active' => $active,
        ]);
    }

    protected function guestCart(?string $sessionId = null): Cart
    {
        return Cart::create(['session_id' => $sessionId ?? 'test-session-'.Str::random(20)]);
    }

    protected function memberCart(User $user): Cart
    {
        return Cart::create(['user_id' => $user->id]);
    }

    /** @return array{customer_name: string, customer_email: string, customer_phone: string, shipping_address: string} */
    protected function customer(): array
    {
        return [
            'customer_name' => 'Test Buyer',
            'customer_email' => 'buyer@voltcart.test',
            'customer_phone' => '0909998887',
            'shipping_address' => '50 Test Road, District 3, HCMC',
        ];
    }
}
