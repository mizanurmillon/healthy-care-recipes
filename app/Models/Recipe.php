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
        'category_id',
        'recipe_name',
        'recipe_image',
        'recipe_video',
        'serving_number',
        'preparation_time',
        'cooking_time',
        'age_group',
        'status',
        'nutrition_info',
        'resource_link',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipe_library()
    {
        return $this->belongsTo(RecipeLibrary::class);
    }

    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }

    public function recipe_instructions()
    {
        return $this->hasMany(RecipeInstruction::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->hasMany(RecipeTag::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
     ];
}

