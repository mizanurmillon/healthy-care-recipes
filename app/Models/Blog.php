<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'category_id' => 'integer',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
