<?php

use App\Http\Controllers\Api\Web\CMS\HomeController;
use App\Http\Controllers\Api\Web\RecipeLibrary\RecipeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\RecipeLibrary\CategoryController;
use App\Http\Controllers\Api\Web\RecipeLibrary\RecipeLibraryController;
use App\Http\Controllers\Api\Web\CMS\TestimonialController;

Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'getAllCategories');
});

Route::controller(RecipeLibraryController::class)->group(function () {
    Route::get('/recipe-libraries', 'getAllLibraries');
});

Route::controller(RecipeController::class)->group(function () {
    Route::get('/recipes', 'getAllRecipes'); 
    Route::get('/recipe/{id}', 'getSingleRecipe');   
    Route::get('/recipes/category/{id}', [RecipeController::class, 'getRecipesByCategory']);
    Route::get('/recipes/tags/{tagId}', [RecipeController::class, 'filterRecipesByTagId']);
    Route::get('/recipes/age-and-library', [RecipeController::class, 'filterRecipesByAgeAndLibrary']);
    Route::get('/recipes/filter', [RecipeController::class, 'filterRecipes']);
});

Route::controller(HomeController::class)->group(function(){
    Route::post('/cms/home-banner/update','homeBanner');
    Route::post('/cms/meal-planner/update','mealPlanner');
});


Route::controller(TestimonialController::class)->group(function(){
    Route::get('/cms/testimonials','index');
    Route::post('/cms/testimonials','store');
    Route::get('/cms/testimonials/{id}','show');
    Route::put('/cms/testimonials/{id}','update');
    Route::delete('/cms/testimonials/{id}','destroy');
    Route::post('/cms/testimonials/{id}/status','status');
});