<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeView extends Model
{
    protected $table = 'recipe_views';

    protected $fillable = [
        'recipe_id',
        // 'user_id',
        'ip_address'
    ];
}
