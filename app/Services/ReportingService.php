<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\StockLog;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportingService
{
    /**
     * Get sales report with filters.
     */
    public static function getSalesReport($filters = [])
    {
        $query = Sale::query();

        // Filter by date range
        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        // Filter by sale type
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        // Filter by payment method
        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        return $query->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 50);
    }

    /**
     * Get fast-moving products (most sold in a period).
     */
    public static function getFastMovingProducts($days = 30, $limit = 10)
    {
        $fromDate = Carbon::now()->subDays($days);

        return Product::select('products.id', 'products.name', 'products.sku', 'products.retail_price')
            ->selectRaw('SUM(JSON_EXTRACT(sales.items, \'$[*].qty\')) as total_qty_sold')
            ->leftJoin('sales', function ($join) use ($fromDate) {
                $join->on('products.id', '=', DB::raw('JSON_EXTRACT(sales.items, \'$[*].product_id\')'))
                    ->where('sales.created_at', '>=', $fromDate);
            })
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.retail_price')
            ->orderByDesc('total_qty_sold')
            ->limit($limit)
            ->get();
    }

    /**
     * Get Profit & Loss report.
     */
    public static function getProfitLossReport($filters = [])
    {
        $fromDate = $filters['from_date'] ?? Carbon::now()->startOfMonth();
        $toDate = $filters['to_date'] ?? Carbon::now();

        // Calculate total revenue by sale type
        $salesByType = Sale::selectRaw('type, COUNT(*) as transaction_count, SUM(total_amount) as revenue')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy('type')
            ->get();

        // Calculate total cost (assuming cost = revenue * cost_margin, we'll use 60% for estimation)
        $costMargin = 0.6; // Adjust based on actual costs

        // Get stock log data for inventory changes
        $inventoryMovement = StockLog::whereBetween('created_at', [$fromDate, $toDate])
            ->selectRaw('source_type, COUNT(*) as transaction_count, SUM(ABS(change)) as units_moved')
            ->groupBy('source_type')
            ->get();

        return [
            'period' => [
                'from' => $fromDate->format('Y-m-d'),
                'to' => $toDate->format('Y-m-d'),
            ],
            'sales_by_type' => $salesByType,
            'inventory_movement' => $inventoryMovement,
            'total_revenue' => $salesByType->sum('revenue'),
            'estimated_cost' => $salesByType->sum('revenue') * $costMargin,
            'estimated_profit' => $salesByType->sum('revenue') * (1 - $costMargin),
            'cost_margin' => $costMargin,
        ];
    }

    /**
     * Get employee activity logs (sales created per user).
     */
    public static function getEmployeeActivityReport($filters = [])
    {
        $query = Sale::selectRaw('user_id, COUNT(*) as sales_count, SUM(total_amount) as total_revenue, AVG(total_amount) as avg_sale_value')
            ->with('user');

        // Filter by date range
        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $query->groupBy('user_id')
            ->orderByDesc('total_revenue')
            ->paginate($filters['per_page'] ?? 20);
    }

    /**
     * Get payment method breakdown.
     */
    public static function getPaymentMethodReport($filters = [])
    {
        $query = Sale::selectRaw('payment_method, COUNT(*) as transaction_count, SUM(total_amount) as total_amount, AVG(total_amount) as avg_amount');

        if (!empty($filters['from_date'])) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        return $query->groupBy('payment_method')
            ->orderByDesc('total_amount')
            ->get();
    }
}
