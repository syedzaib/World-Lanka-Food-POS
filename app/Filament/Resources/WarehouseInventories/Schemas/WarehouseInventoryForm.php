<?php

namespace App\Filament\Resources\WarehouseInventories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Product;

class WarehouseInventoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Product')
                    ->options(fn() => Product::all()->pluck('name', 'id')->toArray())
                    ->searchable()
                    ->required(),
                TextInput::make('quantity')
                    ->label('Quantity')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                TextInput::make('low_stock_threshold')
                    ->label('Low Stock Threshold')
                    ->helperText('Quantity below which an alert will be triggered')
                    ->numeric()
                    ->minValue(0)
                    ->default(10),
            ]);
    }
}
