<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Kacang Mete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Kacang Almond',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        ProductCategory::insert($categories);
    }
}
