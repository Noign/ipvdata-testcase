<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScrapedProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $productIds = [1, 2, 3, 4];  // Jouw product IDs

        $startDate = now()->subYears(5);
        $endDate = now();
        $date = clone $startDate;

        while ($date <= $endDate) {
            foreach ($productIds as $productId) {
                DB::table('scraped_products')->insert([
                    'product_id' => $productId,
                    'basic_sales' => $faker->numberBetween(100000000, 300000000),
                    'bonus_sales' => $faker->numberBetween(1000000, 150000000),
                    'created_at' => $date->format('Y-m-d 00:00:00'),
                    'updated_at' => $date->format('Y-m-d 00:00:00'),
                ]);
            }
            $date->addDay();
        }
    }
}
