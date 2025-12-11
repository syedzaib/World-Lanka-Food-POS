@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Fast-Moving Products Report</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Filters</h2>
        <form method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Period (Days)</label>
                <input type="number" name="days" value="{{ $days }}" min="1" class="border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Limit</label>
                <input type="number" name="limit" value="{{ $limit }}" min="1" class="border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 self-end">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Product</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">SKU</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Qty Sold ({{ $days }} days)</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm">{{ $product->name }}</td>
                        <td class="px-6 py-3 text-sm">{{ $product->sku ?? 'N/A' }}</td>
                        <td class="px-6 py-3 text-sm">{{ number_format($product->retail_price, 2) }}</td>
                        <td class="px-6 py-3 text-right text-sm font-semibold">{{ $product->total_qty_sold ?? 0 }}</td>
                        <td class="px-6 py-3 text-right text-sm font-semibold">{{ number_format(($product->total_qty_sold ?? 0) * $product->retail_price, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-3 text-center text-gray-500">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
