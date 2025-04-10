<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function meals()
    {
        return $this->hasMany(Meal::class);
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
