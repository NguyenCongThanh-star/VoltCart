<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Apple',
            'ASUS',
            'Lenovo',
            'Acer',
            'Dell',
            'HP',
            'Samsung',
            'Xiaomi',
            'OPPO',
            'realme',
            'Logitech',
            'Keychron',
            'Sony',
            'Western Digital',
            'Anker',
            'UGREEN',
        ];

        // Pick up any brand added to products.csv so ProductSeeder never misses a foreign key.
        $csvPath = base_path('../DATA/sample-data/products.csv');
        if (is_file($csvPath)) {
            $handle = fopen($csvPath, 'r');
            if ($handle !== false) {
                $header = fgetcsv($handle);
                if (is_array($header) && isset($header[0])) {
                    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
                }
                $brandIdx = is_array($header) ? array_search('brand', $header, true) : false;
                if ($brandIdx !== false) {
                    while (($row = fgetcsv($handle)) !== false) {
                        $name = trim((string) ($row[$brandIdx] ?? ''));
                        if ($name !== '' && ! in_array($name, $brands, true)) {
                            $brands[] = $name;
                        }
                    }
                }
                fclose($handle);
            }
        }

        foreach ($brands as $name) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
