@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Employee Activity Report</h1>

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

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Employee</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Sales Count</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Total Revenue</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Avg Sale Value</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($employees as $employee)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm">{{ $employee->user->name ?? 'Unknown' }}</td>
                        <td class="px-6 py-3 text-right text-sm font-semibold">{{ $employee->sales_count }}</td>
                        <td class="px-6 py-3 text-right text-sm font-semibold">{{ number_format($employee->total_revenue, 2) }}</td>
                        <td class="px-6 py-3 text-right text-sm">{{ number_format($employee->avg_sale_value, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-3 text-center text-gray-500">No employee activity found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $employees->links() }}
    </div>
</div>
@endsection
