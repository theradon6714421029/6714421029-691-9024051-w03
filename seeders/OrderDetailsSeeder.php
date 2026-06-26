<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderDetailsSeeder extends Seeder
{
    public function run()
    {
        DB::table('order_details')->insert([
            'order_id' => 1,
            'product_id' => 1,
            'quantity' => 2,
            'subtotal' => 110.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
