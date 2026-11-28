<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('category_product')->insert([
            ['category_name' => 'Elektronik', 'description' => 'Laptop, handphone, dan perangkat elektronik lainnya', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Aksesoris', 'description' => 'Mouse, keyboard, headset, dan aksesoris komputer', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Makanan', 'description' => 'Makanan dan minuman siap saji', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
