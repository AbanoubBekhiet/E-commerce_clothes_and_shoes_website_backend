<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'T-Shirts',
            'Shirts',
            'Pants',
            'Jeans',
            'Jackets',
            'Hoodies',
            'Dresses',
            'Shoes',
            'Accessories',
            'Bags',
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
