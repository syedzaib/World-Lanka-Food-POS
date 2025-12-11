<?php

namespace App\Models;
use Filament\Forms\Form; 
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;


class WarehouseInventory extends Model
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