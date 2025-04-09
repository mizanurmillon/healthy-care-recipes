<?php
namespace App\Http\Controllers\Api\Web\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    public function getCategories()
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error(null, 'User not found', 404);
        }

        $data = Category::withCount([
            'recipes' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            },
        ])->get();

        if (! $data) {
            return $this->error(null, 'Categories not found', 404);
        }

        return $this->success($data, 'Categories fetched successfully', 200);
    }
}
