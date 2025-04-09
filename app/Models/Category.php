<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['category_name', 'status'];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class);
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}
