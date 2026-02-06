<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Affiliate User',
            'email' => 'affiliate@test.com',
            'password' => Hash::make('password'),
            'payment_info' => 'SPEI - 1234567890',
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Cooky',
            'email' => 'cooky@test.com',
            'password' => Hash::make('password'),
            'role' => 'business',
        ]);

    }
}
