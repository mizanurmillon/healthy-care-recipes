<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\BlogController;

Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('admin.blogs.index');
    Route::get('/blog/create', 'create')->name('admin.blogs.create');
    Route::post('/blog/store', 'store')->name('admin.blogs.store');
    Route::get('/blog/edit/{id}', 'edit')->name('admin.blogs.edit');
    Route::post('/blog/update/{id}', 'update')->name('admin.blogs.update');
    Route::post('/blog/status/{id}', 'status')->name('admin.blogs.status');
    Route::delete('/blog/destroy/{id}', 'destroy')->name('admin.blogs.destroy');
});

