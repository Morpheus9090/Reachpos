<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'branch_id'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
