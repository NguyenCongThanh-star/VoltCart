<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::updateOrCreate(
            ['code' => 'VOLT200K'],
            [
                'discount_amount' => 200000,
                'min_order_amount' => 3000000,
                'is_active' => true,
            ]
        );
    }
}
