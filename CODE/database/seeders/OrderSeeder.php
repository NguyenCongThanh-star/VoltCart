<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use App\Services\PricingService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', User::ROLE_CUSTOMER)->get()->keyBy('email');
        $products = Product::all()->keyBy('slug');
        $coupon = Coupon::where('code', 'VOLT200K')->first();
        $pricing = app(PricingService::class);

        if ($products->isEmpty()) {
            $this->command?->warn('No products found. Run ProductSeeder before OrderSeeder.');
            return;
        }

        // 15 don hang mau rai trong 30 ngay gan day, du 5 trang thai de test lich su don va bao cao
        $samples = [
            [
                'days_ago' => 28,
                'seq' => 1,
                'user_email' => 'hoa.member@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'macbook-air-m3-13-16gb-512gb', 'qty' => 1],
                    ['slug' => 'ugreen-usb-c-hub-7-in-1', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 25,
                'seq' => 1,
                'user_email' => null,
                'guest' => ['name' => 'Trần Quốc Bảo', 'email' => 'bao.tran@example.com', 'phone' => '0909123456', 'address' => '125 Lê Lợi, Quận 1, TP.HCM'],
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'iphone-16-128gb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 22,
                'seq' => 1,
                'user_email' => 'thanh.member@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'lenovo-ideapad-slim-5-r5-512gb', 'qty' => 1],
                    ['slug' => 'logitech-mx-master-3s', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 20,
                'seq' => 1,
                'user_email' => 'nam.le@example.com',
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_CANCELLED,
                'use_coupon' => false,
                'items' => [
                    ['slug' => 'xiaomi-redmi-note-14-pro-256gb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 18,
                'seq' => 1,
                'user_email' => 'huy.pham@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'samsung-galaxy-s25-ultra-256gb', 'qty' => 1],
                    ['slug' => 'ugreen-nexode-65w-gan', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 15,
                'seq' => 1,
                'user_email' => 'hoa.member@example.com',
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => false,
                'items' => [
                    ['slug' => 'keychron-k2-pro', 'qty' => 1],
                    ['slug' => 'ugreen-usb-c-100w-2m', 'qty' => 2],
                ],
            ],
            [
                'days_ago' => 13,
                'seq' => 1,
                'user_email' => null,
                'guest' => ['name' => 'Nguyễn Thị Mai', 'email' => 'mai.nguyen@example.com', 'phone' => '0912345678', 'address' => '72 Nguyễn Thị Minh Khai, Quận 3, TP.HCM'],
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'asus-vivobook-15-oled-16gb-512gb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 10,
                'seq' => 1,
                'user_email' => 'nam.le@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'dell-inspiron-15-3530-16gb-512gb', 'qty' => 1],
                    ['slug' => 'samsung-t7-shield-1tb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 8,
                'seq' => 1,
                'user_email' => 'thanh.member@example.com',
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_COMPLETED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'apple-airpods-4-anc', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 6,
                'seq' => 1,
                'user_email' => 'huy.pham@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_SHIPPING,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'lenovo-loq-15-i5-rtx4050', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 4,
                'seq' => 1,
                'user_email' => 'hoa.member@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_SHIPPING,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'sony-wh-1000xm5', 'qty' => 1],
                    ['slug' => 'anker-powercore-20000mah-30w', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 3,
                'seq' => 1,
                'user_email' => 'nam.le@example.com',
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_CONFIRMED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'samsung-galaxy-a55-5g-128gb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 2,
                'seq' => 1,
                'user_email' => null,
                'guest' => ['name' => 'Võ Minh Trí', 'email' => 'tri.vo@example.com', 'phone' => '0987654321', 'address' => '15 Võ Văn Ngân, Thủ Đức, TP.HCM'],
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_CANCELLED,
                'use_coupon' => false,
                'items' => [
                    ['slug' => 'wd-black-sn770-1tb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 1,
                'seq' => 1,
                'user_email' => 'hoa.member@example.com',
                'payment' => Order::PAYMENT_COD,
                'status' => Order::STATUS_PENDING,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'iphone-16-pro-max-256gb', 'qty' => 1],
                ],
            ],
            [
                'days_ago' => 1,
                'seq' => 2,
                'user_email' => 'thanh.member@example.com',
                'payment' => Order::PAYMENT_BANK_TRANSFER,
                'status' => Order::STATUS_CONFIRMED,
                'use_coupon' => true,
                'items' => [
                    ['slug' => 'hp-pavilion-15-16gb-512gb', 'qty' => 1],
                ],
            ],
        ];

        // Neu da co don hang roi thi bo qua de chay lai db:seed khong bi trung
        if (Order::exists()) {
            $this->command?->info('Orders already exist, skipping OrderSeeder.');
            return;
        }

        $seeded = 0;

        foreach ($samples as $sample) {
            $placedAt = Carbon::now()->subDays($sample['days_ago'])->setTime(9 + ($seeded % 8), 15);
            $code = sprintf('VC-%s-%04d', $placedAt->format('Ymd'), $sample['seq']);

            $user = $sample['user_email'] ? $users->get($sample['user_email']) : null;
            if ($sample['user_email'] && ! $user) {
                continue;
            }

            $lines = [];
            $subtotal = 0;
            foreach ($sample['items'] as $entry) {
                $product = $products->get($entry['slug']);
                if (! $product) {
                    continue;
                }
                $unitPrice = $pricing->priceFor($product, $user);
                $qty = (int) $entry['qty'];
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                ];
                $subtotal += $unitPrice * $qty;
            }

            if ($lines === []) {
                continue;
            }

            $appliedCoupon = ($sample['use_coupon'] && $coupon && $subtotal >= $coupon->min_order_amount)
                ? $coupon
                : null;

            $customerName = $user ? $user->name : $sample['guest']['name'];
            $customerEmail = $user ? $user->email : $sample['guest']['email'];
            $customerPhone = $user ? ($user->phone ?? '0900000000') : $sample['guest']['phone'];
            $shippingAddress = $user ? ($user->address ?? 'TP.HCM') : $sample['guest']['address'];

            $order = Order::updateOrCreate(
                ['code' => $code],
                [
                    'user_id' => $user?->id,
                    'coupon_id' => $appliedCoupon?->id,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail,
                    'customer_phone' => $customerPhone,
                    'shipping_address' => $shippingAddress,
                    'payment_method' => $sample['payment'],
                    'discount' => $appliedCoupon ? $appliedCoupon->discount_amount : 0,
                    'shipping_fee' => OrderService::SHIPPING_FEE,
                    'status' => $sample['status'],
                ]
            );

            $order->timestamps = false;
            $order->created_at = $placedAt;
            $order->updated_at = $placedAt;
            $order->save();

            foreach ($lines as $line) {
                OrderItem::updateOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_id' => $line['product_id'],
                    ],
                    [
                        'product_name' => $line['product_name'],
                        'unit_price' => $line['unit_price'],
                        'quantity' => $line['quantity'],
                    ]
                );

                // R-08: an order that is not cancelled holds its stock, as OrderService::place() does,
                // so cancelling it later (R-09) gives back only what was taken.
                if ($sample['status'] !== Order::STATUS_CANCELLED) {
                    Product::whereKey($line['product_id'])->decrement('stock', $line['quantity']);
                }
            }

            $seeded++;
        }

        $this->command?->info("Seeded {$seeded} sample orders across the last 30 days.");
    }
}
