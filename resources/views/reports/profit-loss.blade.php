@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Profit & Loss Report</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Filters</h2>
        <form method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ $filters['from_date']->format('Y-m-d') }}" class="border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ $filters['to_date']->format('Y-m-d') }}" class="border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 self-end">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Total Revenue</h3>
            <p class="text-3xl font-bold text-green-600">{{ number_format($data['total_revenue'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Estimated Cost ({{ intval($data['cost_margin'] * 100) }}%)</h3>
            <p class="text-3xl font-bold text-orange-600">{{ number_format($data['estimated_cost'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Estimated Profit</h3>
            <p class="text-3xl font-bold text-blue-600">{{ number_format($data['estimated_profit'], 2) }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-semibold text-gray-600 mb-2">Profit Margin</h3>
            <p class="text-3xl font-bold text-indigo-600">{{ intval((1 - $data['cost_margin']) * 100) }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-100 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold">Sales by Type</h2>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Type</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Transactions</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($data['sales_by_type'] as $sale)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm">{{ ucfirst($sale->type) }}</td>
                            <td class="px-6 py-3 text-right text-sm">{{ $sale->transaction_count }}</td>
                            <td class="px-6 py-3 text-right text-sm font-semibold">{{ number_format($sale->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-center text-gray-500 text-sm">No data available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-100 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold">Inventory Movement</h2>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Source</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Transactions</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Units Moved</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($data['inventory_movement'] as $movement)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm">{{ ucfirst(str_replace('_', ' ', $movement->source_type)) }}</td>
                            <td class="px-6 py-3 text-right text-sm">{{ $movement->transaction_count }}</td>
                            <td class="px-6 py-3 text-right text-sm font-semibold">{{ $movement->units_moved }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-center text-gray-500 text-sm">No data available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
