<?php

namespace App\Filament\Resources\ShopInventories\Pages;

use App\Filament\Resources\ShopInventories\ShopInventoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShopInventories extends ListRecords
{
    protected static string $resource = ShopInventoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
