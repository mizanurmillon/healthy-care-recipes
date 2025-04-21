<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\BlogController;
use App\Http\Controllers\Api\Web\ReviewController;
use App\Http\Controllers\Api\Web\WishlistController;
use App\Http\Controllers\Api\Web\Dashboard\RecipeController;
use App\Http\Controllers\Api\Web\Dashboard\CategoryController;
use App\Http\Controllers\Api\Web\Dashboard\RecipeUpdateController;
use App\Http\Controllers\Api\Web\MealPlansController;

Route::controller(BlogController::class)->group(function () {
    Route::get('/blogs', 'getAllBlogs');
    Route::get('/blog/{slug}', 'getBlogById');
});

Route::group(['middleware' => ['jwt.verify']], function () {
    
    Route::group(['middleware' => ['user']], function () {
        Route::controller(ReviewController::class)->group(function () {
            Route::post('/review/{id}', 'store');
        });
    
        Route::controller(WishlistController::class)->group(function () {
            Route::post('/wishlist/{id}', 'store');
            Route::get('/wishlists', 'getWishlist');
        });
    
        Route::controller(RecipeController::class)->group(function () {
            Route::post('/recipe/store', 'store');
            Route::get('/my-recipes', 'getRecipes');
            Route::get('/my-recipe-details/{id}', 'RecipeDetails');
            
        });

        Route::controller(RecipeUpdateController::class)->group(function () {
            Route::post('/recipe/update/{id}', 'update');
        });

        Route::controller(CategoryController::class)->group(function () {
            Route::get('/get-categories', 'getCategories');
        });

        Route::controller(MealPlansController::class)->group(function () {
            Route::post('/meal-plans/{id}', 'store');
            Route::get('/get-meal-plans', 'getPlans');
            Route::delete('/meal/{id}', 'destroy');
            Route::post('/meal-update/{id}', 'update');
        });
    });
    
});

Route::controller(ReviewController::class)->group(function () {
    Route::get('/reviews-by-pagination/{id}', 'getReviewsByPagination');
    Route::get('/reviews/{id}', 'getReviews');
});