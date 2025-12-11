<?php

namespace App\Filament\Resources\ShopInventories\Pages;

use App\Filament\Resources\ShopInventories\ShopInventoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopInventory extends EditRecord
{
    protected static string $resource = ShopInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
