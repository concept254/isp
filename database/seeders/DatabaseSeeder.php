<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@isptech.co.za')],
            [
                'name' => 'Super Admin',
                'password' => env('ADMIN_PASSWORD', 'ChangeMe@2026!'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            ContentSeeder::class,
            ServicesSeeder::class,
            ShopSeeder::class,
            NewsSeeder::class,
            PagesSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
