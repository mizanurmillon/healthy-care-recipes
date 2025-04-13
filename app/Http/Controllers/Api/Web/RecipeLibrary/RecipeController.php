<?php

namespace App\Http\Controllers\Api\Web\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\Category;
use App\Models\RecipeView;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RecipeController extends Controller
{
    use ApiResponse;

    public function getSingleRecipe($id)
    {
        $recipe = Recipe::with(['user', 'recipe_library', 'category', 'ingredients', 'tags', 'instructions'])
            ->where('status', 'active')
            ->find($id);

        if (!$recipe) {
            return $this->error([], 'Recipe not found', 404);
        }

        // $user_id = Auth::user()->id ?? 1;
        // $ip_address = request()->ip();
        // $already_viewed = RecipeView::where('recipe_id', $recipe->id)->where('ip_address', $ip_address)->exists();

        // if (!$already_viewed) {
        //     $recipe->increment('views');
        //     RecipeView::create([
        //         'recipe_id' => $recipe->id,
        //         // 'user_id' => $user_id,
        //         'ip_address' => $ip_address
        //     ]);
        // }

        $recipe->increment('views');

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
            'tag_names' => $recipe->tags ?? 'N/A',
            'total_ingredients' => $recipe->ingredients->count(),
            'ingredients' => $recipe->ingredients,
            'instructions' => $recipe->instructions,
            'nutritions' => $recipe->nutrition_info,
            'views' => $recipe->views,
            'average_rating' => number_format($recipe->reviews()->avg('rating'), 1),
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
                'views' => $recipe->views
            ];
        });

        if ($recipes->isEmpty()) {
            return $this->error([], 'No recipes found', 404);
        }

        return $this->success($recipes, 'Recipes fetched successfully!', 200);
    }

    public function getTrendingRecipes()
    {
        $recipes = Recipe::with(['user', 'recipe_library', 'category', 'tags'])
            ->where('status', 'active')
            ->orderByDesc('views')
            ->take(10)
            ->get();

        $user = Auth::user();

        $data = $recipes->map(function ($recipe) use ($user) {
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
                'tag_names' => $recipe->tags ?? 'N/A',
                'views' => $recipe->views,
                'is_wishlisted' => $user ? $user->wishlists()->where('recipe_id', $recipe->id)->exists() : false,
                'average_rating' => number_format($recipe->reviews()->avg('rating'), 1),
            ];
        });


        return $this->success($data, 'Trending recipes fetched successfully!', 200);
    }

    // public function getTrendingRecipes()
    // {
    //     $recipes = Recipe::with(['user', 'recipe_library', 'category', 'tags', 'reviews'])
    //         ->where('status', 'active')
    //         ->orderByDesc('views')
    //         ->take(10)
    //         ->get();
    
    //     $user = auth()->user(); 
    
    //     $wishlistedIds = [];
    
    //     if ($user) {
    //         // Get the recipe IDs that the user has bookmarked
    //         $wishlistedIds = $user->wishlists()->pluck('recipe_id')->toArray();
    //     }
    
    //     $data = $recipes->map(function ($recipe) use ($wishlistedIds) {
    //         return [
    //             'id' => $recipe->id,
    //             'recipe_name' => $recipe->recipe_name,
    //             'recipe_image' => $recipe->recipe_image,
    //             'age_group' => $recipe->age_group,
    //             'serving_number' => $recipe->serving_number,
    //             'preparation_time' => $recipe->preparation_time,
    //             'cooking_time' => $recipe->cooking_time,
    //             'recipe_creator' => $recipe->user->name ?? 'N/A',
    //             'library_name' => $recipe->recipe_library->diet_name ?? 'N/A',
    //             'category_name' => $recipe->category->category_name ?? 'N/A',
    //             'tag_names' => $recipe->tags ?? [],
    //             'views' => $recipe->views,
    //             'is_wishlisted' => in_array($recipe->id, $wishlistedIds),
    //             'average_rating' => number_format($recipe->reviews->avg('rating'), 1),
    //         ];
    //     });
    
    //     return $this->success($data, 'Trending recipes fetched successfully!', 200);
    // }
}
