<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\Wishlist;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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

    public function getWishlist()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], "Unauthorized", 404);
        }

        $data = Wishlist::with('recipe:id,user_id,recipe_library_id,recipe_name,recipe_image,serving_number,preparation_time,cooking_time,age_group', 'recipe.user:id,name', 'recipe.recipeLibrary:id,diet_name')->where('user_id', $user->id)->get();

        if (!$data) {
            return $this->error([], "Wishlist Not Found", 404);
        }

        return $this->success($data, "Wishlist Found Successfully", 200);
    }
}
