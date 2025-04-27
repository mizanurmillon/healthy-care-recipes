<?php

namespace App\Http\Controllers\Api\Web\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeInstruction;
use App\Models\RecipeTag;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecipeController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'recipe_name'       => 'required|string|max:100',
            'recipe_image'      => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'recipe_video'      => 'nullable|mimes:mp4,mov,avi,wmv|max:20480',
            'category_id'       => 'required|exists:categories,id',
            'recipe_library_id' => 'required|exists:recipe_libraries,id',
            'tags'              => 'required|array',
            'tags.*'            => 'required|string|max:50',
            'age_group'         => 'required',
            'serving_number'    => 'required|integer',
            'preparation_time'  => 'required|integer',
            'cooking_time'      => 'required|integer',
            'ingredients'       => 'required|array',
            'ingredients.*'     => 'required|string|max:255',
            'instructions'      => 'required|array',
            'instructions.*'    => 'required|string|max:500',
            'nutrition_info'    => 'required|string',
            'resource_link'     => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 404);
        }

        $user = auth()->user();

        if (! $user) {
            return $this->error(null, 'User not found', 404);
        }

        if ($request->hasFile('recipe_image')) {
            $image     = $request->file('recipe_image');
            $imageName = uploadImage($image, 'recipe');
        }

        if ($request->hasFile('recipe_video')) {
            $video     = $request->file('recipe_video');
            $videoName = uploadImage($video, 'recipe');
        } else {
            $videoName = null;
        }

        $data = Recipe::create([
            'user_id'           => $user->id,
            'recipe_name'       => $request->recipe_name,
            'recipe_image'      => $imageName,
            'recipe_video'      => $videoName,
            'category_id'       => $request->category_id,
            'recipe_library_id' => $request->recipe_library_id,
            'age_group'         => $request->age_group,
            'serving_number'    => $request->serving_number,
            'preparation_time'  => $request->preparation_time,
            'cooking_time'      => $request->cooking_time,
            'nutrition_info'    => $request->nutrition_info,
            'resource_link'     => $request->resource_link,
            'status'            => 'inactive',
        ]);

        if ($request->tags) {
            foreach ($request->tags as $tag) {
                $tag = RecipeTag::create([
                    'recipe_id' => $data->id,
                    'tag_name'  => $tag,
                ]);
            }
        }

        if ($request->ingredients) {
            foreach ($request->ingredients as $ingredient) {
                $ingredient = Ingredient::create([
                    'recipe_id'       => $data->id,
                    'ingredient_name' => $ingredient,
                ]);
            }
        }

        if ($request->instructions) {
            foreach ($request->instructions as $instruction) {
                $instruction = RecipeInstruction::create([
                    'recipe_id' => $data->id,
                    'step'      => $instruction,
                ]);
            }
        }

        $data->load('tags', 'instructions', 'ingredients');

        return $this->success($data, 'Recipe created successfully', 200);
    }


    // public function getRecipes(Request $request)
    // {
    //     $user = auth()->user();

    //     if (! $user) {
    //         return $this->error(null, 'User not found', 404);
    //     }

    //     $item = 10;

    //     $query = Recipe::with(
    //         'user:id,name',
    //         'category:id,category_name',
    //         'recipe_library:id,diet_name'
    //     )
    //     ->select('id', 'user_id', 'recipe_library_id', 'category_id', 'recipe_name', 'recipe_image', 'serving_number', 'preparation_time', 'cooking_time', 'age_group','views')       
    //     ->withAvg('reviews', 'rating')
    //     ->where('user_id', $user->id);

    //     // Check if there's a search term
    //     if ($request->has('search') && $request->search != '') {
    //         $query->where('recipe_name', 'like', '%' . $request->search . '%');
    //     }

    //     // Check if there's a category filter
    //     if ($request->has('category_id') && $request->category_id != '') {
    //         $query->where('category_id', $request->category_id);
    //     }

    //     // Get the total count before pagination
    //     $total = $query->count();

    //     if ($request->has('item') && $request->item != '') {
    //         $item = $request->item;
    //     }

    //     // Paginate after applying the search filter
    //     $data = $query->paginate($item);

    //     // Format average rating
    //     $data->getCollection()->transform(function ($recipe) {
    //         if (isset($recipe->reviews_avg_rating)) {
    //             $recipe->reviews_avg_rating = round($recipe->reviews_avg_rating, 1); // Round to 1 decimal place
    //         }
    //         return $recipe;
    //     });

    //     if ($data->isEmpty()) {
    //         return $this->error(null, 'Recipes not found', 404);
    //     }

    //     $response = [
    //         'total'   => $total,
    //         'recipes' => $data,
    //     ];

    //     return $this->success($response, 'Recipes fetched successfully', 200);
    // }


    public function getRecipes(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error(null, 'User not found', 404);
        }

        $item = $request->input('item', 10);

        $query = Recipe::with([
            'user:id,name',
            'category:id,category_name',
            'recipe_library:id,diet_name',
            'ingredients:id,recipe_id',
            'tags:id,tag_name'
        ])
            ->where('user_id', $user->id);

        if ($request->has('search') && $request->search != '') {
            $query->where('recipe_name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $total = $query->count();

        $recipes = $query->paginate($item);

        $recipes->getCollection()->transform(function ($recipe) use ($user) {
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
                'tag_names' => $recipe->tags->pluck('tag_name'),
                'total_ingredients' => $recipe->ingredients->count(),
                'views' => $recipe->views,
                'is_wishlisted' => auth()->check() ? auth()->user()->wishlists()->where('recipe_id', $recipe->id)->exists() : false,
                'average_rating' => number_format($recipe->reviews()->avg('rating'), 1)
            ];
        });

        if ($recipes->isEmpty()) {
            return $this->error([], 'Recipes not found', 404);
        }

        $response = [
            'total'   => $total,
            'recipes' => $recipes,
        ];

        return $this->success($response, 'Recipes fetched successfully', 200);
    }


    // public function RecipeDetails($id)
    // {
    //     $user = auth()->user();

    //     $data = Recipe::with(
    //         'tags',
    //         'ingredients',
    //         'instructions',
    //     )
    //         ->where('user_id', $user->id)
    //         ->where('id', $id)->first();

    //     if (! $data) {
    //         return $this->error(null, 'Recipe not found', 404);
    //     }
    //     return $this->success($data, 'Recipe fetched successfully', 200);
    // }

    public function RecipeDetails($id)
    {
        $user = auth()->user();
        $recipe = Recipe::with([
            'tags:id,recipe_id,tag_name',
            'ingredients',
            'instructions',
            'user:id,name',
            'recipe_library:id,diet_name',
            'category:id,category_name'
        ])
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if (! $recipe) {
            return $this->error(null, 'Recipe not found', 404);
        }

        // increase views
        $recipe->views = $recipe->views + 1;
        $recipe->save();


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
            'tag_names' => $recipe->tags->pluck('tag_name'),
            'total_ingredients' => $recipe->ingredients->count(),
            'ingredients' => $recipe->ingredients,
            'instructions' => $recipe->instructions,
            'views' => $recipe->views,
            'is_wishlisted' => auth()->check() ? auth()->user()->wishlists()->where('recipe_id', $recipe->id)->exists() : false,
            'average_rating' => number_format($recipe->reviews()->avg('rating'), 1)
        ];

        return $this->success($recipe, 'Recipe fetched successfully', 200);
    }
}
