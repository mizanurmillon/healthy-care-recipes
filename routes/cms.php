<?php

use App\Http\Controllers\Web\Backend\CMS\HomeBannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeOurMealPlannerController;
use App\Http\Controllers\Web\Backend\CMS\HomePageController;
use App\Http\Controllers\Web\Backend\CMS\HomeTestimonialController;
use App\Http\Controllers\Web\Backend\CMS\HomeWhyChooseUsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'admin'])->controller(HomePageController::class)->group(function () {
    Route::get('/cms/home','index')->name('cms.home');
    // Route::get('/cms/our-meal-planner','ourMealPlanner')->name('cms.ourMealPlanner');
    // Route::get('/cms/testimonial','testimonial')->name('cms.testimonial');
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

Route::middleware(['web', 'auth', 'admin'])->controller(HomeTestimonialController::class)->group(function () {
    Route::get('/cms/testimonial','testimonial')->name('cms.testimonial');
   Route::get('/cms/home-testimonial/create','create')->name('cms.home.testimonial.create');
   Route::post('/cms/home-testimonial/store','store')->name('cms.home.testimonial.store');
   Route::get('/cms/home-testimonial/edit/{id}','edit')->name('cms.home.testimonial.edit');
   Route::put('/cms/home-testimonial/update/{id}','update')->name('cms.home.testimonial.update');
   Route::delete('/cms/home-testimonial/destroy/{id}','destroy')->name('cms.home.testimonial.destroy');
   Route::get('/cms/home-testimonial/status/{id}','status')->name('cms.home.testimonial.status'); 
});