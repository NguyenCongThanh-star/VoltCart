<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            [
                'name' => 'Điện thoại',
                'slug' => 'dien-thoai',
                'description' => 'Các dòng smartphone chính hãng từ Apple, Samsung, Xiaomi, OPPO, vivo, realme.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Laptop',
                'slug' => 'laptop',
                'description' => 'Laptop văn phòng, học tập, lập trình và gaming chính hãng.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Phụ kiện',
                'slug' => 'phu-kien',
                'description' => 'Tai nghe, chuột, bàn phím cơ, sạc nhanh và ổ cứng di động.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}