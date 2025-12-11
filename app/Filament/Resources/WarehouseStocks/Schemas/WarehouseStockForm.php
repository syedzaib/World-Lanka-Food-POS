<?php

namespace App\Filament\Resources\WarehouseStocks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use App\Models\Product;

class WarehouseStockForm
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
                TextInput::make('min_threshold')
                    ->label('Minimum Threshold')
                    ->helperText('Quantity below which the stock is considered low')
                    ->numeric()
                    ->minValue(0)
                    ->default(5),
            ]);
    }
}
