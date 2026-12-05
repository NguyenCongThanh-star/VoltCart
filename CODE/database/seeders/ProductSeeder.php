<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = base_path('../DATA/sample-data/products.csv');
        if (!file_exists($csvPath)) {
            $this->command->error('Khong tim thay file: ' . $csvPath);
            return;
        }

        $categoryMap = DB::table('categories')->pluck('id', 'slug')->toArray();

        $sourceImgDir = base_path('../DATA/sample-data/images');
        $targetImgDir = storage_path('app/public/products');
        if (!File::exists($targetImgDir)) {
            File::makeDirectory($targetImgDir, 0755, true);
        }

        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle);
        $now = now();
        $index = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < count($header)) {
                continue;
            }
            if (count($row) > count($header)) {
                $descParts = array_slice($row, count($header) - 1);
                $row = array_slice($row, 0, count($header) - 1);
                $row[] = implode(',', $descParts);
            }

            $data = array_combine($header, $row);
            $categoryId = $categoryMap[$data['category_slug']] ?? null;
            if (!$categoryId) {
                continue;
            }

            $imageName = $data['image'];
            $srcFile = $sourceImgDir . DIRECTORY_SEPARATOR . $imageName;
            if (File::exists($srcFile)) {
                File::copy($srcFile, $targetImgDir . DIRECTORY_SEPARATOR . $imageName);
            }

            $ramGb = $this->parseSizeGb($data['ram']);
            $storageGb = $this->parseSizeGb($data['storage']);
            $screenSize = $this->parseScreenSize($data['screen']);

            $specLines = ['Hang: ' . $data['brand']];
            if ($data['ram'] !== 'None') {
                $specLines[] = 'RAM: ' . $data['ram'];
            }
            if ($data['storage'] !== 'None') {
                $specLines[] = 'O cung: ' . $data['storage'];
            }
            if ($data['screen'] !== 'None') {
                $specLines[] = 'Man hinh: ' . $data['screen'];
            }

            DB::table('products')->updateOrInsert(
                ['slug' => $data['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $data['name'],
                    'slug' => $data['slug'],
                    'brand' => $data['brand'],
                    'ram_gb' => $ramGb,
                    'storage_gb' => $storageGb,
                    'screen_size' => $screenSize,
                    'guest_price' => (int) $data['guest_price'],
                    'member_price' => (int) $data['member_price'],
                    'stock' => (int) $data['stock'],
                    'description' => $data['description'],
                    'specifications' => implode("\n", $specLines),
                    'is_featured' => $index < 8,
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $index++;
        }

        fclose($handle);
    }

    private function parseSizeGb(string $value): ?int
    {
        if ($value === 'None' || $value === '') {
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
        if ($value === 'None' || $value === '') {
            return null;
        }
        if (preg_match('/(\d+(?:\.\d+)?)/', $value, $m)) {
            return (float) $m[1];
        }
        return null;
    }
}