<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Web\BlogController;

Route::controller(BlogController::class)->group(function () {
    Route::get('/blogs', 'getAllBlogs');
    Route::get('/blog/{slug}', 'getBlogById');
});