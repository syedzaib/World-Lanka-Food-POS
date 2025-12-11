<?php

namespace App\Console\Commands;

use App\Models\InventoryAlert;
use App\Models\WarehouseInventory;
use App\Models\ShopInventory;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class CheckLowStockCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-low-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check inventory levels and create alerts for low stock items';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking low stock items...');

        // Check warehouse inventory
        $lowWarehouse = WarehouseInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        foreach ($lowWarehouse as $item) {
            $this->createOrUpdateAlert($item->product_id, 'warehouse', $item->quantity, $item->low_stock_threshold);
        }

        // Check shop inventory
        $lowShop = ShopInventory::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
        foreach ($lowShop as $item) {
            $this->createOrUpdateAlert($item->product_id, 'shop', $item->quantity, $item->low_stock_threshold);
        }

        // Resolve alerts for items that are no longer low
        $this->resolveResolvedAlerts();

        $this->info('Low stock check completed.');
    }

    /**
     * Create or update an inventory alert.
     */
    private function createOrUpdateAlert($productId, $inventoryType, $currentQuantity, $threshold)
    {
        $existingAlert = InventoryAlert::where('product_id', $productId)
            ->where('inventory_type', $inventoryType)
            ->where('status', 'active')
            ->first();

        if (!$existingAlert) {
            // Create new alert
            $alert = InventoryAlert::create([
                'product_id' => $productId,
                'inventory_type' => $inventoryType,
                'current_quantity' => $currentQuantity,
                'low_stock_threshold' => $threshold,
                'status' => 'active',
            ]);

            $product = $alert->product;
            $message = "{$product->name} ({$inventoryType}) stock is low: {$currentQuantity} units";

            // Send Filament notification to all admin users
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Notification::make()
                    ->title('Low Stock Alert')
                    ->body($message)
                    ->warning()
                    ->sendToDatabase($admin);
            }

            $this->line("Alert created: {$message}");
        } else {
            // Update existing alert with current quantities
            $existingAlert->update([
                'current_quantity' => $currentQuantity,
                'low_stock_threshold' => $threshold,
            ]);
        }
    }

    /**
     * Resolve alerts for items that are no longer low.
     */
    private function resolveResolvedAlerts()
    {
        $activeAlerts = InventoryAlert::where('status', 'active')->get();

        foreach ($activeAlerts as $alert) {
            $inventory = match ($alert->inventory_type) {
                'warehouse' => WarehouseInventory::where('product_id', $alert->product_id)->first(),
                'shop' => ShopInventory::where('product_id', $alert->product_id)->first(),
            };

            // If item is now above threshold, resolve the alert
            if ($inventory && $inventory->quantity > $inventory->low_stock_threshold) {
                $alert->resolve();
                $this->line("Alert resolved for product ID {$alert->product_id} ({$alert->inventory_type})");
            }
        }
    }
}
