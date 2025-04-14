<?php

namespace App\Http\Controllers\Api\Web\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use App\Models\RecipeLibrary;

class RecipeLibraryController extends Controller
{
    use ApiResponse;

    public function getAllLibraries()
    {
        $data = RecipeLibrary::where('status', 'active')
                            ->withCount(['recipes' => function ($query) {
                                $query->where('status', 'active');
                            }])->get(['id', 'diet_name', 'image']);

        if ($data->isEmpty()) {
            return $this->error([], 'Library not found', 200);
        }

        return $this->success($data, 'Library fetch successful!', 200);
    }
}
