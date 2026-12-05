<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $users = [
            [
                'name' => 'Admin VoltCart',
                'email' => 'admin@voltcart.vn',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'phone' => '0901234567',
                'address' => '02 Vo Oanh, Binh Thanh, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Huynh Nhat Hoa',
                'email' => 'bitmap1701@gmail.com',
                'password' => Hash::make('User@123'),
                'role' => 'customer',
                'phone' => '0917751107',
                'address' => '1130/20 Pham The Hien, Quan 8, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Nguyen Cong Thanh',
                'email' => 'congthanhthcs@gmail.com',
                'password' => Hash::make('User@123'),
                'role' => 'customer',
                'phone' => '0978564651',
                'address' => '48 Nguyen Hue, Quan 1, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Le Hoang Nam',
                'email' => 'nam.le@gmail.com',
                'password' => Hash::make('User@123'),
                'role' => 'customer',
                'phone' => '0938112233',
                'address' => '310 Cach Mang Thang 8, Quan 3, TP.HCM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Pham Gia Huy',
                'email' => 'huy.pham@gmail.com',
                'password' => Hash::make('User@123'),
                'role' => 'customer',
                'phone' => '0977556677',
                'address' => '89 Phan Van Tri, Go Vap, TP.HCM',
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