<?php

namespace App\Http\Controllers\Web\Backend;




use App\Models\User;
use App\Models\Blog;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\RecipeLibrary;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index() {

        $total_user = User::where('role', '!=', 'admin')->count();

        $total_blog = Blog::count();

        $total_recipe = Recipe::count();

        $total_recipe_library = RecipeLibrary::count();
        
        
        return view('backend.layouts.index', compact('total_user', 'total_blog', 'total_recipe', 'total_recipe_library'));
    }
}
