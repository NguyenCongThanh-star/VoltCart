<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Điện thoại',
                'slug' => 'smartphones',
                'description' => 'Các dòng smartphone chính hãng từ Apple, Samsung, Xiaomi, OPPO, realme.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laptop',
                'slug' => 'laptops',
                'description' => 'Laptop văn phòng, học tập, lập trình và gaming chính hãng.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Phụ kiện',
                'slug' => 'accessories',
                'description' => 'Tai nghe, chuột, bàn phím cơ, sạc nhanh, hub chuyển đổi và ổ cứng di động.',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
