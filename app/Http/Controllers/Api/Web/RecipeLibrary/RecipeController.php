<?php

namespace App\Http\Controllers\Api\Web\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\Category;

class RecipeController extends Controller
{
    use ApiResponse;

    public function getSingleRecipe($id)
    {
        $recipe = Recipe::with(['user', 'recipe_library', 'category', 'ingredients', 'tags', 'recipe_instructions'])
            ->where('status', 'active')
            ->find($id);

        if (!$recipe) {
            return $this->error([], 'Recipe not found', 404);
        }

        $data = [
            'id' => $recipe->id,
            'recipe_name' => $recipe->recipe_name,
            'recipe_image' => $recipe->recipe_image,
            'age_group' => $recipe->age_group,
            'serving_number' => $recipe->serving_number,
            'preparation_time' => $recipe->preparation_time,
            'cooking_time' => $recipe->cooking_time,
            'recipe_creator' => $recipe->user->name ?? 'N/A',
            'library_name' => $recipe->recipe_library->diet_name ?? 'N/A',
            'category_name' => $recipe->category->category_name ?? 'N/A',
            'tag_names' => $recipe->tags->pluck('tag_name') ?? 'N/A',
            'total_ingredients' => $recipe->ingredients->count(),
            'ingredients' => $recipe->ingredients->pluck('ingredient_name'),
            'instructions' => $recipe->recipe_instructions->pluck('step'),
            'nutritions' => $recipe->nutrition_info,
            'resource_link' => $recipe->resource_link,
        ];

        return $this->success($data, 'Recipe fetch successful!', 200);
    }
    
    public function getAllRecipes(Request $request)
    {
        $ageGroup = $request->input('age_group');
        $libraryId = $request->input('recipe_library_id');
        $tagId = $request->input('tag_id');
        $categoryId = $request->input('category_id');

        $query = Recipe::with(['user', 'recipe_library', 'category', 'ingredients', 'tags'])
                        ->where('status', 'active');

        if ($ageGroup) {
            $query->where('age_group', $ageGroup);
        }

        if ($libraryId) {
            $query->where('recipe_library_id', $libraryId);
        }

        if ($tagId) {
            $query->whereHas('tags', function ($q) use ($tagId) {
                $q->where('id', $tagId);
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $recipes = $query->get()->map(function ($recipe) {
            return [
                'id' => $recipe->id,
                'recipe_name' => $recipe->recipe_name,
                'recipe_image' => $recipe->recipe_image,
                'age_group' => $recipe->age_group,
                'serving_number' => $recipe->serving_number,
                'preparation_time' => $recipe->preparation_time,
                'cooking_time' => $recipe->cooking_time,
                'recipe_creator' => $recipe->user->name ?? 'N/A',
                'library_name' => $recipe->recipe_library->diet_name ?? 'N/A',
                'category_name' => $recipe->category->category_name ?? 'N/A',
                'tag_names' => $recipe->tags->pluck('tag_name') ?? 'N/A',
                'total_ingredients' => $recipe->ingredients->count(),
            ];
        });

        if ($recipes->isEmpty()) {
            return $this->error([], 'No recipes found', 404);
        }

        return $this->success($recipes, 'Recipes fetched successfully!', 200);
    }
}
