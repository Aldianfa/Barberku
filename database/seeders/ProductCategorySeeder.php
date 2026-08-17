<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Pomade'],
            ['id' => 2, 'name' => 'Hair Care'],
            ['id' => 3, 'name' => 'Beard Care'],
            ['id' => 4, 'name' => 'Styling'],
            ['id' => 5, 'name' => 'Accessories'],
        ];

        foreach ($categories as $category) {
            ProductCategory::updateOrCreate(
                ['id' => $category['id']],
                $category
            );
        }
    }
}
