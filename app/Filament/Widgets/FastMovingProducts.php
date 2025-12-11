<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class FastMovingProducts extends Widget
{
    protected string $view = 'filament.widgets.fast-moving-products';

    public function mount(): void
    {
        $this->products = DB::table('sale_items')
            ->select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // load product names
        $this->products->transform(function ($row) {
            $product = DB::table('products')->where('id', $row->product_id)->first();
            $row->name = $product?->name ?? 'Unknown';
            return $row;
        });
    }

    public function getProducts()
    {
        return $this->products ?? collect();
    }
}
