<?php

use App\Http\Controllers\Web\Backend\CMS\HomeBannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeOurMealPlannerController;
use App\Http\Controllers\Web\Backend\CMS\HomePageController;
use App\Http\Controllers\Web\Backend\CMS\HomeTestimonialController;
use App\Http\Controllers\Web\Backend\CMS\HomeWhyChooseUsController;
use App\Http\Controllers\Web\Backend\CMS\MealPlannerCardController;
use App\Http\Controllers\Web\Backend\CMS\MealPlanningByAgeGroupController;
use App\Http\Controllers\Web\Backend\CMS\ShareYourRecipeController;
use App\Http\Controllers\Web\Backend\RecipeLibrary\CategoryController;
use App\Http\Controllers\Web\Backend\RecipeLibrary\RecipeLibraryController;
use App\Http\Controllers\Web\Backend\RecipeLibrary\RecipeController;

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'admin'])->controller(HomePageController::class)->group(function () {
    Route::get('/cms/home','index')->name('cms.home');
});


Route::middleware(['web', 'auth', 'admin'])->controller(HomeBannerController::class)->group(function () {
    Route::put('/cms/home-banner','update')->name('cms.homeBanner.update');
});


Route::middleware(['web', 'auth', 'admin'])->controller(HomeWhyChooseUsController::class)->group(function () {
    Route::get('/cms/why-choose-us','whyChooseUs')->name('cms.whyChooseUs');
    Route::get('/cms/home-why-choose-us/create','create')->name('cms.home.why-choose-us.create');
    Route::post('/cms/home-why-choose-us/store','store')->name('cms.home.why-choose-us.store');
    Route::get('/cms/home-why-choose-us/edit/{id}','edit')->name('cms.home.why-choose-us.edit');
    Route::put('/cms/home-why-choose-us/update/{id}','update')->name('cms.home.why-choose-us.update');
    Route::delete('/cms/home-why-choose-us/destroy/{id}','destroy')->name('cms.home.why-choose-us.destroy');
    Route::get('/cms/home-why-choose-us/status/{id}','status')->name('cms.home.why-choose-us.status');
});

Route::middleware(['web', 'auth', 'admin'])->controller(HomeOurMealPlannerController::class)->group(function () {
    Route::get('/cms/our-meal-planner','ourMealPlanner')->name('cms.ourMealPlanner'); 
    Route::put('/cms/home-our-meal-planner/update','update')->name('cms.home.our-meal-planner.update');
});


Route::middleware(['web', 'auth', 'admin'])->controller(ShareYourRecipeController::class)->group(function () {
    Route::get('/cms/share-your-recipe','shareYourRecipe')->name('cms.shareYourRecipe'); 
    Route::put('/cms/share-your-recipe/update','update')->name('cms.home.share-your-recipe.update');
});

Route::middleware(['web', 'auth', 'admin'])->controller(MealPlanningByAgeGroupController::class)->group(function () {
    Route::get('/cms/meal-planning','mealPlanning')->name('cms.mealPlanning'); 
    Route::put('/cms/meal-planning/update','update')->name('cms.meal-planning.update');
});

Route::middleware(['web', 'auth', 'admin'])->controller(MealPlannerCardController::class)->group(function () {
    Route::get('/cms/meal-planner-card','mealPlannerCard')->name('cms.mealPlannerCard');
    Route::get('/cms/meal-planner-card/create','create')->name('cms.meal-planner-card.create');
    Route::post('/cms/meal-planner-card/store','store')->name('cms.meal-planner-card.store');
    Route::get('/cms/meal-planner-card/edit/{id}','edit')->name('cms.meal-planner-card.edit');
    Route::put('/cms/meal-planner-card/update/{id}','update')->name('cms.meal-planner-card.update');
    Route::delete('/cms/meal-planner-card/destroy/{id}','destroy')->name('cms.meal-planner-card.destroy');
    Route::get('/cms/meal-planner-card/status/{id}','status')->name('cms.meal-planner-card.status');
});

Route::middleware(['web', 'auth', 'admin'])->controller(HomeTestimonialController::class)->group(function () {
    Route::get('/cms/testimonial','testimonial')->name('cms.testimonial');
    Route::get('/cms/home-testimonial/create','create')->name('cms.home.testimonial.create');
    Route::post('/cms/home-testimonial/store','store')->name('cms.home.testimonial.store');
    Route::get('/cms/home-testimonial/edit/{id}','edit')->name('cms.home.testimonial.edit');
    Route::put('/cms/home-testimonial/update/{id}','update')->name('cms.home.testimonial.update');
    Route::delete('/cms/home-testimonial/destroy/{id}','destroy')->name('cms.home.testimonial.destroy');
    Route::get('/cms/home-testimonial/status/{id}','status')->name('cms.home.testimonial.status'); 
});
// cms end


// recipe library start
Route::middleware(['web', 'auth', 'admin'])->controller(CategoryController::class)->group(function () {
    Route::get('/recipe/library/category','index')->name('recipe.library.category.index');
    Route::get('/recipe/library/category/create','create')->name('recipe.library.category.create');
    Route::post('/recipe/library/category/store','store')->name('recipe.library.category.store');
    Route::get('/recipe/library/category/edit/{id}','edit')->name('recipe.library.category.edit');
    Route::put('/recipe/library/category/update/{id}','update')->name('recipe.library.category.update');
    Route::delete('/recipe/library/category/destroy/{id}','destroy')->name('recipe.library.category.destroy');  
    Route::get('/recipe/library/category/status/{id}','status')->name('recipe.library.category.status');
});

Route::middleware(['web', 'auth', 'admin'])->controller(RecipeLibraryController::class)->group(function () {
    Route::get('/recipe/library','index')->name('recipe.library.index');
    Route::get('/recipe/library/create','create')->name('recipe.library.create');
    Route::post('/recipe/library/store','store')->name('recipe.library.store');
    Route::get('/recipe/library/edit/{id}','edit')->name('recipe.library.edit');
    Route::put('/recipe/library/update/{id}','update')->name('recipe.library.update');
    Route::delete('/recipe/library/destroy/{id}','destroy')->name('recipe.library.destroy');
    Route::get('/recipe/library/status/{id}','status')->name('recipe.library.status'); 
});

Route::middleware(['web', 'auth', 'admin'])->controller(RecipeController::class)->group(function () {
    Route::get('/recipe','index')->name('recipe.index');
    Route::get('/recipe/create','create')->name('recipe.create');
    Route::post('/recipe/store','store')->name('recipe.store');
    Route::get('/recipe/edit/{id}','edit')->name('recipe.edit');
    Route::put('/recipe/update/{id}','update')->name('recipe.update');
    Route::delete('/recipe/destroy/{id}','destroy')->name('recipe.destroy');  
    Route::get('/recipe/status/{id}','status')->name('recipe.status');
});