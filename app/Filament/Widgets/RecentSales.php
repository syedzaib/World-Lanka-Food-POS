<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Sale;

class RecentSales extends Widget
{
    protected string $view = 'filament.widgets.recent-sales';

    public function mount(): void
    {
        $this->sales = Sale::latest()->take(5)->get();
    }

    public function getSales()
    {
        return $this->sales ?? collect();
    }
}
