<?php

namespace App\Filament\Resources\ShopStocks\Pages;

use App\Filament\Resources\ShopStocks\ShopStockResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShopStocks extends ListRecords
{
    protected static string $resource = ShopStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
