<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\RecipeLibrary\CategoryController;

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'getAllCategories');
});
