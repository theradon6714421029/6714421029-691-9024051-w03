<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // เรียกใช้ Seeder ทั้งหมดที่เราสร้างขึ้น
        $this->call([
            CustomersSeeder::class,
            ProductsSeeder::class,
            OrdersSeeder::class,
            OrderDetailsSeeder::class,
        ]);
    }
}
