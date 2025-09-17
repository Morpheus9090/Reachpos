<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'cost',
        'price',
        'stock',
        'image_1',
        'image_2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
