<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\BlogController;

Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('admin.blogs.index');
});