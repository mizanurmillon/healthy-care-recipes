<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeCategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'category_name' => 'All Recipes',
            ],
            [
                'category_name' => 'Breakfast',
            ],
            [
                'category_name' => 'Lunch',
            ],
            [
                'category_name' => 'Dinner',
            ],
            [
                'category_name' => 'Appetizer',
            ],
            [
                'category_name' => 'Beverages',
            ],
            [
                'category_name' => 'Salad',
            ],
            [
                'category_name' => 'Deserts',
            ],
            [
                'category_name' => 'Snacks',
            ]
        ]);
    }
}
