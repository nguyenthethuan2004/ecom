<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Chạy: php artisan migrate:fresh --seed
     * Tài khoản demo: admin@ecom.com / password, khách: minhanh@example.com / password
     */
    public function run(): void
    {
        $this->call([
            DemoDataSeeder::class,
            MenuSeeder::class,
        ]);
    }
}
