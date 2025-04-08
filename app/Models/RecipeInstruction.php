<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecipeInstruction extends Model
{
    use HasFactory;

    protected $fillable = ['recipe_id', 'step'];

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
     ];
}

