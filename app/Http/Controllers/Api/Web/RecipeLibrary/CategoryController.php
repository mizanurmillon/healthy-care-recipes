<?php

namespace App\Http\Controllers\Api\Web\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    public function getAllCategories()
    {
        $data = Category::where('status', 'active')->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Category not found', 200);
        }

        return $this->success($data, 'Category fetch successful!', 200);
    }
}

