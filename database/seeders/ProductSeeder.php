<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            /*
            |--------------------------------------------------------------------------
            | Pomade
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 1,
                'sku' => 'POM001',
                'name' => 'Water Based Pomade Strong Hold',
                'selling_price' => 85000,
                'cost_price' => 55000,
                'stock' => 30,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 1,
                'sku' => 'POM002',
                'name' => 'Oil Based Pomade Classic',
                'selling_price' => 90000,
                'cost_price' => 60000,
                'stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 1,
                'sku' => 'POM003',
                'name' => 'Matte Clay Pomade',
                'selling_price' => 95000,
                'cost_price' => 65000,
                'stock' => 25,
                'minimum_stock' => 5,
            ],

            /*
            |--------------------------------------------------------------------------
            | Hair Care
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 2,
                'sku' => 'HC001',
                'name' => 'Hair Shampoo 250ml',
                'selling_price' => 75000,
                'cost_price' => 50000,
                'stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 2,
                'sku' => 'HC002',
                'name' => 'Hair Conditioner 250ml',
                'selling_price' => 75000,
                'cost_price' => 50000,
                'stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 2,
                'sku' => 'HC003',
                'name' => 'Hair Tonic',
                'selling_price' => 120000,
                'cost_price' => 85000,
                'stock' => 15,
                'minimum_stock' => 3,
            ],
            [
                'category_id' => 2,
                'sku' => 'HC004',
                'name' => 'Hair Serum',
                'selling_price' => 135000,
                'cost_price' => 95000,
                'stock' => 15,
                'minimum_stock' => 3,
            ],

            /*
            |--------------------------------------------------------------------------
            | Beard Care
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 3,
                'sku' => 'BC001',
                'name' => 'Beard Oil',
                'selling_price' => 95000,
                'cost_price' => 65000,
                'stock' => 12,
                'minimum_stock' => 3,
            ],
            [
                'category_id' => 3,
                'sku' => 'BC002',
                'name' => 'Beard Balm',
                'selling_price' => 85000,
                'cost_price' => 55000,
                'stock' => 12,
                'minimum_stock' => 3,
            ],

            /*
            |--------------------------------------------------------------------------
            | Styling
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 4,
                'sku' => 'ST001',
                'name' => 'Hair Spray',
                'selling_price' => 95000,
                'cost_price' => 65000,
                'stock' => 15,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 4,
                'sku' => 'ST002',
                'name' => 'Sea Salt Spray',
                'selling_price' => 110000,
                'cost_price' => 80000,
                'stock' => 10,
                'minimum_stock' => 3,
            ],
            [
                'category_id' => 4,
                'sku' => 'ST003',
                'name' => 'Hair Wax',
                'selling_price' => 85000,
                'cost_price' => 60000,
                'stock' => 18,
                'minimum_stock' => 5,
            ],

            /*
            |--------------------------------------------------------------------------
            | Accessories
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 5,
                'sku' => 'ACC001',
                'name' => 'Pocket Comb',
                'selling_price' => 25000,
                'cost_price' => 12000,
                'stock' => 40,
                'minimum_stock' => 10,
            ],
            [
                'category_id' => 5,
                'sku' => 'ACC002',
                'name' => 'Hair Brush',
                'selling_price' => 45000,
                'cost_price' => 25000,
                'stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => 5,
                'sku' => 'ACC003',
                'name' => 'Travel Pouch',
                'selling_price' => 55000,
                'cost_price' => 30000,
                'stock' => 15,
                'minimum_stock' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
