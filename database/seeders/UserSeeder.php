<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\SellerProfile;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@bookverse.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2 Sellers
        $seller1 = User::create([
            'name' => 'Gramedia Official',
            'email' => 'seller1@bookverse.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);
        SellerProfile::create([
            'user_id' => $seller1->id,
            'store_name' => 'Gramedia Official Store',
            'phone' => '081234567890',
            'address' => 'Jl. Palmerah Barat, Jakarta',
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $seller2 = User::create([
            'name' => 'Buku Ilmu',
            'email' => 'seller2@bookverse.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);
        SellerProfile::create([
            'user_id' => $seller2->id,
            'store_name' => 'Buku Ilmu Store',
            'phone' => '089876543210',
            'address' => 'Jl. Malioboro, Yogyakarta',
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        // 2 Buyers
        User::create([
            'name' => 'John Doe',
            'email' => 'buyer1@bookverse.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'buyer2@bookverse.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);
    }
}
