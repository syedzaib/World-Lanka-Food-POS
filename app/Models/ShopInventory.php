<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopInventory extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'low_stock_threshold',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
