<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'recipe_id' => 'integer',
    ];

    protected $hidden = [
       'created_at',
       'updated_at',
    ];
}
