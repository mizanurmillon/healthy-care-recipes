<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Blog;
use App\Models\RecipeLibrary;
use App\Models\User;

class DashboardController extends Controller
{
    public function index() {
        $user = User::count();
        $blog = Blog::count();
        $recipe = Recipe::count();
        $library = RecipeLibrary::count();
        return view('backend.layouts.index', compact('user', 'blog', 'recipe', 'library'));
    }
}
