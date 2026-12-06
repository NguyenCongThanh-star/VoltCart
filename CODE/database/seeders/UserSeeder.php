<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Mat khau theo quy tac cua web (8-64 ky tu, hoa/thuong/so/ky hieu, khong dung tu pho bien)
        $users = [
            [
                'name' => 'Admin VoltCart',
                'email' => 'admin@voltcart.vn',
                'password' => Hash::make('Sgn#Tech2026!'),
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'phone' => '0901234567',
                'address' => '02 Võ Oanh, Bình Thạnh, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Huỳnh Nhật Hòa',
                'email' => 'bitmap1701@gmail.com',
                'password' => Hash::make('Hoa#Dev2026!'),
                'role' => User::ROLE_CUSTOMER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '0917751107',
                'address' => '1130/20 Phạm Thế Hiển, Quận 8, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Nguyễn Công Thành',
                'email' => 'congthanhthcs@gmail.com',
                'password' => Hash::make('Thanh#Lead2026!'),
                'role' => User::ROLE_CUSTOMER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '0978564651',
                'address' => '48 Nguyễn Huệ, Quận 1, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Lê Hoàng Nam',
                'email' => 'nam.le@gmail.com',
                'password' => Hash::make('Nam#Buy2026!'),
                'role' => User::ROLE_CUSTOMER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '0938112233',
                'address' => '310 Cách Mạng Tháng 8, Quận 3, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Phạm Gia Huy',
                'email' => 'huy.pham@gmail.com',
                'password' => Hash::make('Huy#Shop2026!'),
                'role' => User::ROLE_CUSTOMER,
                'status' => User::STATUS_ACTIVE,
                'phone' => '0977556677',
                'address' => '89 Phan Văn Trị, Gò Vấp, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
