<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Product;

class TotalProducts extends Widget
{
    protected string $view = 'filament.widgets.total-products';

    public function mount(): void
    {
        $this->productsCount = Product::count();
    }

    public function getProductsCount(): int
    {
        return $this->productsCount ?? 0;
    }
}
