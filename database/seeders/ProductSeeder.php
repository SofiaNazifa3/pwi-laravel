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
                'desc_product' => 'Laptop gaming performa tinggi',
                'id_category' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Mouse Wireless',
                'stock_product' => 25,
                'price_product' => 250000,
                'desc_product' => 'Mouse wireless nyaman dan awet',
                'id_category' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $faker = \Faker\Factory::create('id_ID');
        for ($i = 1; $i <= 13; $i++) {
            DB::table('products')->insert([
                'name_product' => ucfirst($faker->word()) . ' ' . $i,
                'stock_product' => $faker->numberBetween(0, 100),
                'price_product' => $faker->numberBetween(5, 500) * 1000,
                'desc_product' => $faker->sentence(),
                'id_category' => rand(1, 3),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
