@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Sales Report</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Filters</h2>
        <form method="GET" class="grid grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ $filters['from_date'] }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ $filters['to_date'] }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sale Type</label>
                <select name="type" class="w-full border rounded px-3 py-2">
                    <option value="">All Types</option>
                    <option value="retail" {{ $filters['type'] === 'retail' ? 'selected' : '' }}>Retail</option>
                    <option value="wholesale" {{ $filters['type'] === 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                    <option value="thakubin" {{ $filters['type'] === 'thakubin' ? 'selected' : '' }}>Thakubin</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Payment Method</label>
                <select name="payment_method" class="w-full border rounded px-3 py-2">
                    <option value="">All Methods</option>
                    <option value="cash" {{ $filters['payment_method'] === 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="card" {{ $filters['payment_method'] === 'card' ? 'selected' : '' }}>Card</option>
                    <option value="credit" {{ $filters['payment_method'] === 'credit' ? 'selected' : '' }}>Credit</option>
                    <option value="online_paid" {{ $filters['payment_method'] === 'online_paid' ? 'selected' : '' }}>Online Paid</option>
                    <option value="bank_transfer" {{ $filters['payment_method'] === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="cod" {{ $filters['payment_method'] === 'cod' ? 'selected' : '' }}>COD</option>
                </select>
            </div>
            <button type="submit" class="col-span-1 bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Invoice No</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Payment</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Amount</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Sold By</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($sales as $sale)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm">{{ $sale->invoice_no }}</td>
                        <td class="px-6 py-3 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-semibold 
                                {{ $sale->type === 'retail' ? 'bg-blue-100 text-blue-800' : ($sale->type === 'wholesale' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800') }}">
                                {{ ucfirst($sale->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-sm">{{ ucfirst(str_replace('_', ' ', $sale->payment_method)) }}</td>
                        <td class="px-6 py-3 text-sm font-semibold">{{ number_format($sale->total_amount, 2) }}</td>
                        <td class="px-6 py-3 text-sm">{{ $sale->user->name ?? 'Unknown' }}</td>
                        <td class="px-6 py-3 text-sm">{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-center text-gray-500">No sales found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $sales->links() }}
    </div>
</div>
@endsection
