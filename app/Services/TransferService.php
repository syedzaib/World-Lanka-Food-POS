<?php

namespace App\Services;

use App\Models\Transfer;
use App\Models\WarehouseInventory;
use App\Models\ShopInventory;
use Illuminate\Support\Facades\DB;

class TransferService
{
    public static function createTransfer($userId, $items)
    {
        return DB::transaction(function() use ($userId, $items) {

            // Generate Transfer Number
            $transferNo = 'TRF-' . str_pad(Transfer::count()+1, 4, '0', STR_PAD_LEFT);

            $transfer = Transfer::create([
                'transfer_no' => $transferNo,
                'created_by' => $userId,
                'items' => $items,
                'status' => 'completed',
            ]);

            foreach ($items as $item) {
                $productId = $item['product_id'];
                $qty = $item['qty'];

                // Deduct from warehouse
                $warehouseStock = WarehouseInventory::firstOrCreate(['product_id' => $productId]);
                $warehouseStock->quantity -= $qty;
                $warehouseStock->save();

                // Log warehouse change
                if (class_exists('\App\\Models\\StockLog')) {
                    \App\Models\StockLog::create([
                        'product_id' => $productId,
                        'change' => -$qty,
                        'source_type' => 'transfer',
                        'source_id' => $transfer->id,
                        'note' => 'Transfer to shop',
                        'user_id' => $userId,
                    ]);
                }

                // Add to shop
                $shopStock = ShopInventory::firstOrCreate(['product_id' => $productId]);
                $shopStock->quantity += $qty;
                $shopStock->save();

                // Log shop change
                if (class_exists('\App\\Models\\StockLog')) {
                    \App\Models\StockLog::create([
                        'product_id' => $productId,
                        'change' => $qty,
                        'source_type' => 'transfer',
                        'source_id' => $transfer->id,
                        'note' => 'Transfer from warehouse',
                        'user_id' => $userId,
                    ]);
                }
            }

            // Generate a simple transfer slip (returned but not persisted)
            $slip = [
                'transfer_no' => $transferNo,
                'created_by' => $userId,
                'items' => $items,
                'status' => 'completed',
                'generated_at' => now()->toDateTimeString(),
            ];

            // Persist slip to the transfer record
            $transfer->slip = $slip;
            $transfer->save();

            return $transfer;
        });
    }
}
