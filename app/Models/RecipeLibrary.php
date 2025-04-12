<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeLibrary extends Model
{
    protected $table = 'recipe_libraries';

    protected $fillable = [
        'diet_name',
        'image',
        'status',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
     ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}
