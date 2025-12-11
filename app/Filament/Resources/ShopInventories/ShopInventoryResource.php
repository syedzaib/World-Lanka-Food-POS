<?php

namespace App\Filament\Resources\ShopInventories;

use App\Filament\Resources\ShopInventories\Pages\CreateShopInventory;
use App\Filament\Resources\ShopInventories\Pages\EditShopInventory;
use App\Filament\Resources\ShopInventories\Pages\ListShopInventories;
use App\Filament\Resources\ShopInventories\Schemas\ShopInventoryForm;
use App\Filament\Resources\ShopInventories\Tables\ShopInventoriesTable;
use App\Models\ShopInventory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ShopInventoryResource extends Resource
{
    protected static ?string $model = ShopInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ShopInventory';

    public static function form(Schema $schema): Schema
    {
        return ShopInventoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShopInventoriesTable::configure($table);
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
            'index' => ListShopInventories::route('/'),
            'create' => CreateShopInventory::route('/create'),
            'edit' => EditShopInventory::route('/{record}/edit'),
        ];
    }
}
