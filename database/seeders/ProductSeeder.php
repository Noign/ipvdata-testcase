<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Coca Cola Regular 1.5L',
                'image' => null,
                'price' => 299,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Coca Cola Zero 1.5L',
                'image' => null,
                'price' => 299,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fanta 1.5L',
                'image' => null,
                'price' => 299,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fanta Zero Sugar 1.5L',
                'image' => null,
                'price' => 299,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
