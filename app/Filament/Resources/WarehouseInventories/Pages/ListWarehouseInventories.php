<?php

namespace App\Filament\Resources\WarehouseInventories\Pages;

use App\Filament\Resources\WarehouseInventories\WarehouseInventoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWarehouseInventories extends ListRecords
{
    protected static string $resource = WarehouseInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
