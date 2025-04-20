<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\Wishlist;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Recipe;

class WishlistController extends Controller
{
    use ApiResponse;
    
    public function store(Request $request, $id)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], "Unauthorized", 404);
        }

        $existingWishlist = Wishlist::where('user_id', $user->id)
        ->where('recipe_id', $id)
        ->first();

        // increase views
        $recipe = Recipe::find($id);
        $recipe->views = $recipe->views + 1;
        $recipe->save();

        if ($existingWishlist) {
            $existingWishlist->delete();
            return $this->success([], "Bookmark Removed Successfully", 200);
        }

        $data = Wishlist::create([
            'user_id' => $user->id,
            'recipe_id' => $id,
        ]);

        if (!$data) {   
            return $this->error([], "Bookmark Not Created", 500);
        }

        return $this->success($data, "Bookmark Created Successfully", 200);
    }

    public function getWishlist(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], "Unauthorized", 404);
        }

        $item = 10;

        $query = Wishlist::with([
            'recipe:id,user_id,recipe_library_id,category_id,recipe_name,recipe_image,serving_number,preparation_time,cooking_time,age_group,views',
            'recipe.user:id,name',
            'recipe.recipe_library:id,diet_name',
            'recipe.category:id,category_name',
        ])
        ->where('user_id', $user->id);

        if($request->item != null) {
            $item = $request->item;
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->whereHas('recipe', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $wishlistCount = $query->count();

        $data = $query->paginate($item);

        $data->each(function ($wishlist) {
            $wishlist->recipe->reviews_avg = number_format($wishlist->recipe->reviews->avg('rating'),1);
            unset($wishlist->recipe->reviews);
        });

        if (!$data) {
            return $this->error([], "Wishlist Not Found", 404);
        }

        $recipe = Recipe::find($data->first()->recipe_id);

        $data =[
            'wishlist_count' => $wishlistCount,
            'wishlist' => $data,
            'recipe_creator' => $user->name,
            'total_ingredients' => $recipe->ingredients->count(),
        ];

        return $this->success($data, "Wishlist Found Successfully", 200);
    }
}
