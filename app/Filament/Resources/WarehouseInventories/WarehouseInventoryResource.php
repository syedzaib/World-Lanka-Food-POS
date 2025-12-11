<?php

namespace App\Filament\Resources\WarehouseInventories;

use App\Filament\Resources\WarehouseInventories\Pages\CreateWarehouseInventory;
use App\Filament\Resources\WarehouseInventories\Pages\EditWarehouseInventory;
use App\Filament\Resources\WarehouseInventories\Pages\ListWarehouseInventories;
use App\Filament\Resources\WarehouseInventories\Schemas\WarehouseInventoryForm;
use App\Filament\Resources\WarehouseInventories\Tables\WarehouseInventoriesTable;
use App\Models\WarehouseInventory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WarehouseInventoryResource extends Resource
{
    protected static ?string $model = WarehouseInventory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'WarehouseInventory';

    public static function form(Schema $schema): Schema
    {
        return WarehouseInventoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WarehouseInventoriesTable::configure($table);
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
            'index' => ListWarehouseInventories::route('/'),
            'create' => CreateWarehouseInventory::route('/create'),
            'edit' => EditWarehouseInventory::route('/{record}/edit'),
        ];
    }
}
