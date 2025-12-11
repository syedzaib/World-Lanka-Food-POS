@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Payment Methods Report</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Filters</h2>
        <form method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ $filters['from_date'] }}" class="border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ $filters['to_date'] }}" class="border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700 self-end">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-100 px-6 py-4 border-b">
                <h2 class="text-lg font-semibold">Payment Method Breakdown</h2>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Payment Method</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Count</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Total Amount</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold">Avg Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($paymentMethods as $method)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-sm">{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</td>
                            <td class="px-6 py-3 text-right text-sm font-semibold">{{ $method->transaction_count }}</td>
                            <td class="px-6 py-3 text-right text-sm font-semibold">{{ number_format($method->total_amount, 2) }}</td>
                            <td class="px-6 py-3 text-right text-sm">{{ number_format($method->avg_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-3 text-center text-gray-500">No payment data found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Summary</h2>
            <div class="space-y-4">
                @php
                    $totalTransactions = $paymentMethods->sum('transaction_count');
                    $totalAmount = $paymentMethods->sum('total_amount');
                @endphp
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Transactions:</span>
                    <span class="font-semibold">{{ $totalTransactions }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Amount:</span>
                    <span class="font-semibold">{{ number_format($totalAmount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Avg Transaction:</span>
                    <span class="font-semibold">{{ number_format($totalAmount / max($totalTransactions, 1), 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
