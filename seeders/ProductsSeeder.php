<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            'name' => 'Latte',
            'description' => 'กาแฟลาเต้ร้อนหอมกรุ่น',
            'price' => 55.00,
            'category' => 'Coffee',
            'stock' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
