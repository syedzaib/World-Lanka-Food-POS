<?php

namespace App\Filament\Resources\ShopStocks\Pages;

use App\Filament\Resources\ShopStocks\ShopStockResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditShopStock extends EditRecord
{
    protected static string $resource = ShopStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
