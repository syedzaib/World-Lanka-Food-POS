<?php

namespace App\Filament\Resources\WarehouseInventories\Pages;

use App\Filament\Resources\WarehouseInventories\WarehouseInventoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWarehouseInventory extends EditRecord
{
    protected static string $resource = WarehouseInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
