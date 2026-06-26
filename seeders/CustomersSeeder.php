<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomersSeeder extends Seeder
{
    public function run()
    {
        DB::table('customers')->insert([
            'name' => 'Somchai Jaidee',
            'email' => 'somchai@example.com',
            'phone' => '0812345678',
            'address' => '123 Coffee Street, Bangkok',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
