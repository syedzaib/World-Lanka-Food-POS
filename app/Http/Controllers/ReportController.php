<?php

namespace App\Http\Controllers;

use App\Services\ReportingService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Sales report page.
     */
    public function sales(Request $request)
    {
        $filters = [
            'from_date' => $request->query('from_date'),
            'to_date' => $request->query('to_date'),
            'type' => $request->query('type'),
            'payment_method' => $request->query('payment_method'),
            'per_page' => $request->query('per_page', 50),
        ];

        $sales = ReportingService::getSalesReport($filters);

        return view('reports.sales', [
            'sales' => $sales,
            'filters' => $filters,
        ]);
    }

    /**
     * Fast-moving products report.
     */
    public function fastMovingProducts(Request $request)
    {
        $days = $request->query('days', 30);
        $limit = $request->query('limit', 10);

        $products = ReportingService::getFastMovingProducts($days, $limit);

        return view('reports.fast-moving-products', [
            'products' => $products,
            'days' => $days,
            'limit' => $limit,
        ]);
    }

    /**
     * Profit & Loss report.
     */
    public function profitLoss(Request $request)
    {
        $filters = [
            'from_date' => $request->query('from_date') ? \Carbon\Carbon::parse($request->query('from_date')) : \Carbon\Carbon::now()->startOfMonth(),
            'to_date' => $request->query('to_date') ? \Carbon\Carbon::parse($request->query('to_date')) : \Carbon\Carbon::now(),
        ];

        $data = ReportingService::getProfitLossReport($filters);

        return view('reports.profit-loss', [
            'data' => $data,
            'filters' => $filters,
        ]);
    }

    /**
     * Employee activity report.
     */
    public function employeeActivity(Request $request)
    {
        $filters = [
            'from_date' => $request->query('from_date'),
            'to_date' => $request->query('to_date'),
            'per_page' => $request->query('per_page', 20),
        ];

        $employees = ReportingService::getEmployeeActivityReport($filters);

        return view('reports.employee-activity', [
            'employees' => $employees,
            'filters' => $filters,
        ]);
    }

    /**
     * Payment method breakdown report.
     */
    public function paymentMethods(Request $request)
    {
        $filters = [
            'from_date' => $request->query('from_date'),
            'to_date' => $request->query('to_date'),
        ];

        $paymentMethods = ReportingService::getPaymentMethodReport($filters);

        return view('reports.payment-methods', [
            'paymentMethods' => $paymentMethods,
            'filters' => $filters,
        ]);
    }
}
