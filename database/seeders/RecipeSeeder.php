<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\RecipeTag;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\RecipeInstruction;
use App\Models\Ingredient;

class RecipeSeeder extends Seeder
{
    public function run()
    {
        // Recipe one
        $recipeId = Recipe::insertGetId([
            'user_id' => 1,
            'recipe_library_id' => 1,
            'category_id' => 1,
            'recipe_name' => 'Banana Oat Pancakes',
            'recipe_image' => 'backend/images/recipe_library/recipe.png',
            'recipe_video' => 'backend/videos/recipe.mp4',
            'serving_number' => 4,
            'preparation_time' => 20,
            'cooking_time' => 30,
            'age_group' => 'adult',
            'views' => 0,
            'status' => 'active',
            'nutrition_info' => 'Calories: 100-150 calories<br>Sodium: 100-150 milligrams<br>Fiber: 5-10 grams<br>Fat: 10-15 grams<br>Carbohydrates: 25-30 grams<br>Protein: 10-15 grams',
            'resource_link' => 'https://example.com/banana-oat-pancakes',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        RecipeTag::insert([
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Gluten free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Dairy free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Nut free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        Ingredient::insert([
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '2 ripe bananas',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1 cup rolled oats',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '2 eggs',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 cup milk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1 tsp vanilla extract',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        RecipeInstruction::insert([
            [
                'recipe_id' => $recipeId,
                'step' => 'Mash the bananas in a large bowl until smooth.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Add eggs and vanilla extract to the bananas and mix well.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Grind the oats into a flour using a food processor or blender.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Combine oat flour with banana mixture and add milk gradually until you get a pancake batter consistency.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Heat a non-stick pan over medium heat and pour 1/4 cup portions of batter.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Cook for 2-3 minutes until bubbles form on the surface, then flip and cook for another 1-2 minutes.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
        
        // Recipe two
        $recipeId = Recipe::insertGetId([
            'user_id' => 4,
            'recipe_library_id' => 3,
            'category_id' => 5,
            'recipe_name' => 'Chocolate Chip Cookies',
            'recipe_image' => 'backend/images/recipe_library/recipe.png',
            'recipe_video' => 'backend/videos/recipe.mp4',
            'serving_number' => 4,
            'preparation_time' => 20,
            'cooking_time' => 30,
            'age_group' => 'teen',
            'views' => 0,
            'status' => 'active',
            'nutrition_info' => 'Calories: 100-150 calories<br>Sodium: 100-150 milligrams<br>Fiber: 5-10 grams<br>Fat: 10-15 grams<br>Carbohydrates: 25-30 grams<br>Protein: 10-15 grams',
            'resource_link' => 'https://example.com/chocolate-chip-cookies',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        RecipeTag::insert([
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Gluten free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Dairy free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'tag_name' => 'Nut free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        Ingredient::insert([
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '2 cups all-purpose flour',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 cup sugar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 cup brown sugar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '2 teaspoons baking powder',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 teaspoon baking soda',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 teaspoon salt',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '2 cups semisweet chocolate chips',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 cup butter, melted',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'ingredient_name' => '1/2 cup granulated sugar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        RecipeInstruction::insert([
            [
                'recipe_id' => $recipeId,
                'step' => 'Preheat oven to 375°F (190°C).',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'In a large bowl, combine the flour, sugar, brown sugar, baking powder, baking soda, and salt. Stir in the chocolate chips and melted butter.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Cook the cookies in batches, allowing them to cool before serving.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'In a separate bowl, mix the melted butter and granulated sugar.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Place the cooled cookies on a baking sheet and drizzle with the butter and sugar mixture.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'recipe_id' => $recipeId,
                'step' => 'Bake for 10-12 minutes, or until the cookies are golden brown and crispy.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),  
            ]
        ]); 

        // Recipe three
        $recipeId = Recipe::insertGetId([
            'user_id' => 2,
            'recipe_library_id' => 2,
            'category_id' => 6,
            'recipe_name' => 'Avocado Toast with Egg',
            'recipe_image' => 'backend/images/recipe_library/recipe.png',
            'recipe_video' => 'backend/videos/recipe.mp4',
            'serving_number' => 2,
            'preparation_time' => 10,
            'cooking_time' => 5,
            'age_group' => 'adult',
            'views' => 0,
            'status' => 'active',
            'nutrition_info' => 'Calories: 250-300 calories<br>Fiber: 5-8 grams<br>Protein: 10-12 grams<br>Fat: 15-20 grams<br>Carbohydrates: 20-25 grams',
            'resource_link' => 'https://example.com/avocado-toast-egg',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        RecipeTag::insert([
            ['recipe_id' => $recipeId, 'tag_name' => 'Vegetarian', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'tag_name' => 'High protein', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        Ingredient::insert([
            ['recipe_id' => $recipeId, 'ingredient_name' => '2 slices whole grain bread', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 ripe avocado', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '2 eggs', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Salt and pepper to taste', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => 'Chili flakes (optional)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        RecipeInstruction::insert([
            ['recipe_id' => $recipeId, 'step' => 'Toast the bread slices until golden and crisp.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Mash the avocado in a bowl with a fork, season with salt and pepper.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Fry or poach the eggs to your preference.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Spread avocado on toast, top with the egg and sprinkle chili flakes.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        // Recipe four
        $recipeId = Recipe::insertGetId([
            'user_id' => 2,
            'recipe_library_id' => 4,
            'category_id' => 6,
            'recipe_name' => 'Strawberry Yogurt Parfait',
            'recipe_image' => 'backend/images/recipe_library/recipe.png',
            'recipe_video' => 'backend/videos/recipe.mp4',
            'serving_number' => 2,
            'preparation_time' => 10,
            'cooking_time' => 0,
            'age_group' => 'teen',
            'views' => 0,
            'status' => 'active',
            'nutrition_info' => 'Calories: 200-250 calories<br>Fiber: 2-3 grams<br>Protein: 10-15 grams<br>Fat: 5-10 grams<br>Carbohydrates: 25-30 grams',
            'resource_link' => 'https://example.com/yogurt-parfait',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        RecipeTag::insert([
            ['recipe_id' => $recipeId, 'tag_name' => 'Gluten free', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'tag_name' => 'Quick snack', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        Ingredient::insert([
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 cup Greek yogurt', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1/2 cup granola (gluten-free)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 cup fresh strawberries (sliced)', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 tbsp honey', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        RecipeInstruction::insert([
            ['recipe_id' => $recipeId, 'step' => 'In a glass or jar, layer half of the yogurt.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Add a layer of granola and sliced strawberries.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Repeat the layers with the remaining ingredients.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Drizzle honey on top before serving.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        // Recipe five
        $recipeId = Recipe::insertGetId([
            'user_id' => 3,
            'recipe_library_id' => 2,
            'category_id' => 2,
            'recipe_name' => 'Avocado Toast',
            'recipe_image' => 'backend/images/recipe_library/recipe.png',
            'recipe_video' => 'backend/videos/recipe.mp4',
            'serving_number' => 2,
            'preparation_time' => 10,
            'cooking_time' => 0,
            'age_group' => 'teen',
            'views' => 0,
            'status' => 'active',   
            'nutrition_info' => 'Calories: 200-250 calories<br>Fiber: 2-3 grams<br>Protein: 10-15 grams<br>Fat: 5-10 grams<br>Carbohydrates: 25-30 grams',
            'resource_link' => 'https://example.com/avocado-toast',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        RecipeTag::insert([
            ['recipe_id' => $recipeId, 'tag_name' => 'Egg free', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'tag_name' => 'Quick snack', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        Ingredient::insert([
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 avocado', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 slice whole grain bread', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 tbsp olive oil', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'ingredient_name' => '1 tbsp lemon juice', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        RecipeInstruction::insert([
            ['recipe_id' => $recipeId, 'step' => 'Toast the whole grain bread.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Slice the avocado and drizzle with olive oil and lemon juice.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['recipe_id' => $recipeId, 'step' => 'Place the avocado slices on top of the toasted bread.', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

    }
}
