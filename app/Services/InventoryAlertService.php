<?php

namespace App\Services;

use App\Models\WarehouseInventory;
use App\Models\ShopInventory;
use Filament\Notifications\Notification;

class InventoryAlertService
{
    public static function checkLowStock()
    {
        $lowWarehouse = WarehouseInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        $lowShop = ShopInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();

        $alerts = [];

        foreach ($lowWarehouse as $item) {
            $alerts[] = "Warehouse stock low: {$item->product->name} ({$item->quantity})";
        }

        foreach ($lowShop as $item) {
            $alerts[] = "Shop stock low: {$item->product->name} ({$item->quantity})";
        }

        // Send notifications in Filament
        foreach ($alerts as $alert) {
            Notification::make()
                ->title('Low Stock Alert')
                ->body($alert)
                ->warning()
                ->send(); 
        }

        return $alerts;
    }
}
