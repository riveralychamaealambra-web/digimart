<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'stock',
        'image',
        'description',
    ];

    // Each product belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
