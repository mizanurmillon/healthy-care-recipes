<?php

namespace Database\Seeders;

use App\Models\RecipeLibrary;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeLibrarySeeder extends Seeder
{

    public function run(): void
    {
        RecipeLibrary::insert([
            [
                'diet_name' => 'Keto Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'Mediterranean Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'Vegan Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'Paleo Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'Low-Carb Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'DASH Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ],
            [
                'diet_name' => 'Carnivore Diet Recipe',
                'image'     => 'backend/images/recipe_library/library.png'
            ]
        ]);
    }
}
