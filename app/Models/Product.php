<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'category_id',
        'retail_price',
        'wholesale_price',
        'thakubin_price',
        'is_grocery',
        'show_on_frontend',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
