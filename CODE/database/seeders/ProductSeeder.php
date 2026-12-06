<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Slugs highlighted on the home page (balanced across laptops, smartphones and accessories).
     *
     * @var list<string>
     */
    private const FEATURED_SLUGS = [
        'macbook-air-m3-13-16gb-512gb',
        'asus-rog-strix-g16-i7-rtx4060',
        'lenovo-ideapad-slim-5-r5-512gb',
        'iphone-16-pro-max-256gb',
        'samsung-galaxy-s25-ultra-256gb',
        'xiaomi-15-256gb',
        'apple-airpods-4-anc',
        'logitech-mx-master-3s',
    ];

    public function run(): void
    {
        $csvPath = base_path('../DATA/sample-data/products.csv');
        if (! is_file($csvPath)) {
            $this->command?->error('Sample data file not found: ' . $csvPath);
            return;
        }

        $categories = Category::all()->keyBy('slug');
        $brands = Brand::all()->keyBy('slug');

        $sourceImgDir = base_path('../DATA/sample-data/images');
        $targetImgDir = storage_path('app/public/products');
        if (! File::exists($targetImgDir)) {
            File::makeDirectory($targetImgDir, 0755, true);
        }

        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            $this->command?->error('Cannot open sample data file: ' . $csvPath);
            return;
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);
            return;
        }
        // Strip UTF-8 BOM from first header cell if present.
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < count($header)) {
                continue;
            }
            if (count($row) > count($header)) {
                $descParts = array_slice($row, count($header) - 1);
                $row = array_slice($row, 0, count($header) - 1);
                $row[] = implode(',', $descParts);
            }

            $data = array_combine($header, array_map('trim', $row));
            if ($data === false) {
                continue;
            }

            $category = $categories->get($data['category_slug']);
            $brandSlug = Str::slug($data['brand']);
            $brand = $brands->get($brandSlug);

            if (! $category || ! $brand) {
                $this->command?->warn("Skipped {$data['slug']}: missing category ({$data['category_slug']}) or brand ({$data['brand']}).");
                continue;
            }

            $guestPrice = (int) $data['guest_price'];
            $memberPrice = min((int) $data['member_price'], $guestPrice);

            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                    'name' => $data['name'],
                    'ram_gb' => $this->parseSizeGb($data['ram']),
                    'storage_gb' => $this->parseSizeGb($data['storage']),
                    'screen_size' => $this->parseScreenSize($data['screen']),
                    'guest_price' => $guestPrice,
                    'member_price' => $memberPrice,
                    'stock' => (int) $data['stock'],
                    'description' => $data['description'],
                    'is_featured' => in_array($data['slug'], self::FEATURED_SLUGS, true),
                    'status' => Product::STATUS_ACTIVE,
                ]
            );

            // Copy product image into storage/app/public/products and register primary image row.
            $imageName = $data['image'];
            if ($imageName !== '') {
                $srcFile = $sourceImgDir . DIRECTORY_SEPARATOR . $imageName;
                $destFile = $targetImgDir . DIRECTORY_SEPARATOR . $imageName;
                if (File::exists($srcFile)) {
                    File::copy($srcFile, $destFile);
                    ProductImage::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'sort_order' => 0,
                        ],
                        [
                            'path' => 'products/' . $imageName,
                            'alt_text' => $product->name,
                            'is_primary' => true,
                        ]
                    );
                } else {
                    $this->command?->warn("Image file missing for {$data['slug']}: {$srcFile}");
                }
            }

            // Save non-empty product specs.
            $specs = [
                ['label' => 'Hãng sản xuất', 'value' => $brand->name],
                ['label' => 'Danh mục', 'value' => $category->name],
            ];
            if ($data['ram'] !== '' && strcasecmp($data['ram'], 'None') !== 0) {
                $specs[] = ['label' => 'RAM', 'value' => $data['ram']];
            }
            if ($data['storage'] !== '' && strcasecmp($data['storage'], 'None') !== 0) {
                $specs[] = ['label' => 'Bộ nhớ / Ổ cứng', 'value' => $data['storage']];
            }
            if ($data['screen'] !== '' && strcasecmp($data['screen'], 'None') !== 0) {
                $specs[] = ['label' => 'Màn hình', 'value' => $data['screen']];
            }
            $specs[] = ['label' => 'Bảo hành', 'value' => '12 tháng chính hãng'];

            foreach ($specs as $order => $spec) {
                ProductSpecification::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'label' => $spec['label'],
                    ],
                    [
                        'value' => $spec['value'],
                        'sort_order' => $order + 1,
                    ]
                );
            }

            $count++;
        }

        fclose($handle);
        $this->command?->info("Seeded {$count} products with images and specifications.");
    }

    private function parseSizeGb(string $value): ?int
    {
        if ($value === '' || strcasecmp($value, 'None') === 0) {
            return null;
        }
        if (preg_match('/(\d+)\s*TB/i', $value, $m)) {
            return (int) $m[1] * 1024;
        }
        if (preg_match('/(\d+)\s*GB/i', $value, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    private function parseScreenSize(string $value): ?float
    {
        if ($value === '' || strcasecmp($value, 'None') === 0) {
            return null;
        }
        if (preg_match('/(\d+(?:\.\d+)?)/', $value, $m)) {
            return (float) $m[1];
        }

        return null;
    }
}
