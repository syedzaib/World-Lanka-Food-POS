<?php

namespace App\Filament\Resources\ShopStocks;

use App\Filament\Resources\ShopStocks\Pages\CreateShopStock;
use App\Filament\Resources\ShopStocks\Pages\EditShopStock;
use App\Filament\Resources\ShopStocks\Pages\ListShopStocks;
use App\Filament\Resources\ShopStocks\Schemas\ShopStockForm;
use App\Filament\Resources\ShopStocks\Tables\ShopStocksTable;
use App\Models\ShopStock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ShopStockResource extends Resource
{
    protected static ?string $model = ShopStock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Shop Stock';

    public static function form(Schema $schema): Schema
    {
        return ShopStockForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShopStocksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShopStocks::route('/'),
            'create' => CreateShopStock::route('/create'),
            'edit' => EditShopStock::route('/{record}/edit'),
        ];
    }
}
