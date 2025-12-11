use Filament\Widgets\Widget;

class LowStockWidget extends Widget
{
    protected static string $view = 'filament.widgets.low-stock-widget';

    public function getData(): array
    {
        $lowWarehouse = WarehouseInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        $lowShop = ShopInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();

        return [
            'lowWarehouse' => $lowWarehouse,
            'lowShop' => $lowShop,
        ];
    }
}
