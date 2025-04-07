<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipe_library_id',
        'recipe_name',
        'recipe_image',
        'recipe_video',
        'serving_number',
        'preparation_time',
        'cooking_time',
        'age_group',
        'views',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipeLibrary()
    {
        return $this->belongsTo(RecipeLibrary::class);
    }

    // public function getRecipeImageUrlAttribute()
    // {
    //     return asset('uploads/recipe/' . $this->recipe_image);
    // }
}
