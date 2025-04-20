<?php

use App\Http\Controllers\Api\Web\CMS\HomeController;
use App\Http\Controllers\Api\Web\CMS\MealPlanningCardController;
use App\Http\Controllers\Api\Web\RecipeLibrary\RecipeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\RecipeLibrary\CategoryController;
use App\Http\Controllers\Api\Web\RecipeLibrary\RecipeLibraryController;
use App\Http\Controllers\Api\Web\CMS\TestimonialController;
use App\Http\Controllers\Api\Web\CMS\WhyChooseUsController;

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'getAllCategories');
});

Route::controller(RecipeLibraryController::class)->group(function () {
    Route::get('/recipe-libraries', 'getAllLibraries');
});

Route::controller(RecipeController::class)->group(function () {
    Route::get('/guest/recipes','getAllRecipes');
    Route::get('/single-recipe/{id}', 'getSingleRecipe');
    Route::get('/guest/trending-recipes', 'getTrendingRecipes');
});

Route::group(['middleware' => ['jwt.verify']], function () {
    Route::controller(RecipeController::class)->group(function () {
        Route::get('/auth/trending-recipes', 'getTrendingRecipes');
        Route::get('/auth/recipes','getAllRecipes');
    });
});

Route::controller(HomeController::class)->group(function(){
    Route::get('/cms/home-banner','getHomeBanner');
    Route::get('/cms/meal-planner','getMealPlanner');
    Route::get('/cms/share-your-recipe','getShareYourRecipe');
    Route::get('/cms/meal-planning-by-age-group','getMealPlanningByAgeGroup');
});

Route::get('/cms/testimonial', [TestimonialController::class, 'getTestimonials']);
Route::get('/cms/why-choose-us', [WhyChooseUsController::class, 'getWhyChooseUs']);
Route::get('/cms/meal-planner-card', [MealPlanningCardController::class, 'getMealPlanningCard']);