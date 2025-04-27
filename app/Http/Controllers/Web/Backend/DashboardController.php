<?php

namespace App\Http\Controllers\Web\Backend;

<<<<<<< HEAD
use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Blog;
use App\Models\RecipeLibrary;
use App\Models\User;
=======
use App\Models\Blog;
use App\Models\User;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\RecipeLibrary;
use App\Http\Controllers\Controller;
>>>>>>> 8b0799218fe3c786881a2c9ec4e03e1c32643939

class DashboardController extends Controller
{
    public function index() {
<<<<<<< HEAD
        $user = User::count();
        $blog = Blog::count();
        $recipe = Recipe::count();
        $library = RecipeLibrary::count();
        return view('backend.layouts.index', compact('user', 'blog', 'recipe', 'library'));
=======

        $total_user = User::where('role', '!=', 'admin')->count();

        $total_blog = Blog::count();

        $total_recipe = Recipe::count();

        $total_recipe_library = RecipeLibrary::count();
        
        
        return view('backend.layouts.index', compact('total_user', 'total_blog', 'total_recipe', 'total_recipe_library'));
>>>>>>> 8b0799218fe3c786881a2c9ec4e03e1c32643939
    }
}
