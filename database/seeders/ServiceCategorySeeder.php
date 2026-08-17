<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Haircut'],
            ['id' => 2, 'name' => 'Chemical'],
            ['id' => 3, 'name' => 'Refreshment'],
            ['id' => 4, 'name' => 'Bundling'],
        ];

        foreach ($categories as $category) {
            ServiceCategory::updateOrCreate(
                ['id' => $category['id']],
                $category
            );
        }
    }
}
