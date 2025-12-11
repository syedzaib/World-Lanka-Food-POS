<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\ShopInventory;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public static function createSale($userId, $type, $items, $paymentMethod, $creditName = null)
    {
        return DB::transaction(function() use ($userId, $type, $items, $paymentMethod, $creditName) {
            // Generate invoice number
            $invoiceNo = 'INV-' . str_pad(Sale::count()+1, 5, '0', STR_PAD_LEFT);

            // Calculate total amount
            $total = array_sum(array_map(fn($i) => $i['qty'] * $i['price'], $items));

            // Create Sale record first so we can reference it from stock logs
            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'user_id' => $userId,
                'type' => $type,
                'items' => $items,
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'credit_name' => $creditName,
            ]);

            // Deduct items from shop inventory and log with reference to sale id
            foreach ($items as $item) {
                $productId = $item['product_id'];
                $qty = $item['qty'];

                $shopStock = ShopInventory::firstOrCreate(['product_id' => $productId]);
                $shopStock->quantity -= $qty;
                $shopStock->save();

                // Create stock log entry for accountability
                if (class_exists('\App\\Models\\StockLog')) {
                    \App\Models\StockLog::create([
                        'product_id' => $productId,
                        'change' => -$qty,
                        'source_type' => 'sale',
                        'source_id' => $sale->id,
                        'note' => "Sale (type={$type}, payment={$paymentMethod})",
                        'user_id' => $userId,
                    ]);
                }
            }

            return $sale;
        });
    }

    /**
     * Process a Sale model that was already created (e.g. created via Filament form)
     * This avoids creating a duplicate Sale record when using resource create flows.
     */
    public static function processCreatedSale(\App\Models\Sale $sale)
    {
        return DB::transaction(function() use ($sale) {
            $items = $sale->items ?? [];
            $type = $sale->type;
            $paymentMethod = $sale->payment_method;

            // Ensure invoice_no exists
            if (empty($sale->invoice_no)) {
                $sale->invoice_no = 'INV-' . str_pad(Sale::count()+1, 5, '0', STR_PAD_LEFT);
            }

            foreach ($items as $item) {
                $productId = $item['product_id'];
                $qty = $item['qty'];

                $shopStock = ShopInventory::firstOrCreate(['product_id' => $productId]);
                $shopStock->quantity -= $qty;
                $shopStock->save();

                if (class_exists('\App\\Models\\StockLog')) {
                    \App\Models\StockLog::create([
                        'product_id' => $productId,
                        'change' => -$qty,
                        'source_type' => 'sale',
                        'source_id' => $sale->id,
                        'note' => "Processed existing Sale (id={$sale->id})",
                        'user_id' => $sale->user_id,
                    ]);
                }
            }

            // Recalculate total_amount if missing
            if (empty($sale->total_amount)) {
                $total = array_sum(array_map(fn($i) => $i['qty'] * $i['price'], $items));
                $sale->total_amount = $total;
            }

            $sale->save();

            return $sale;
        });
    }
}
