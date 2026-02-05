<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        Business::create([
            'name' => 'Mi Plataforma',
            'slug' => Str::slug('Mi Plataforma'),
            'owner_user_id' => $admin->id,
            'is_active' => true,
        ]);
    }
}
