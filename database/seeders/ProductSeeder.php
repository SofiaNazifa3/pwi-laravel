<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            [
                'name_product' => 'Laptop ASUS ROG',
                'stock_product' => 10,
                'price_product' => 15000000,
                'desc_product' => 'Laptop gaming performa tinggi'
            ],
            [
                'name_product' => 'Mouse Wireless Logitech',
                'stock_product' => 25,
                'price_product' => 250000,
                'desc_product' => 'Mouse wireless nyaman dan awet'
            ]
        ]);
    }
}