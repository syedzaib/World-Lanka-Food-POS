<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\WarehouseStock;
use App\Models\ShopInventory;
use App\Models\Product;
use Illuminate\Support\Collection;

class LowStockProducts extends Widget
{
    protected string $view = 'filament.widgets.low-stock-products';

    public function mount(): void
    {
        $products = collect();

        $warehouseLow = WarehouseStock::with('product')
            ->whereColumn('quantity', '<=', 'min_threshold')
            ->get();

        foreach ($warehouseLow as $ws) {
            if ($ws->product) {
                $products->push([
                    'id' => $ws->product->id,
                    'name' => $ws->product->name,
                    'location' => 'warehouse',
                    'quantity' => $ws->quantity,
                    'threshold' => $ws->min_threshold,
                ]);
            }
        }

        $shopLow = ShopInventory::with('product')
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->get();

        foreach ($shopLow as $si) {
            if ($si->product) {
                $products->push([
                    'id' => $si->product->id,
                    'name' => $si->product->name,
                    'location' => 'shop',
                    'quantity' => $si->quantity,
                    'threshold' => $si->low_stock_threshold,
                ]);
            }
        }

        $this->lowStock = $products->sortBy('quantity')->values()->take(8);
    }

    public function getLowStock(): Collection
    {
        return $this->lowStock ?? collect();
    }
}
