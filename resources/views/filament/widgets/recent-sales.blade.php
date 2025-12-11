<div class="filament-widget p-4">
    <h3 class="text-sm font-medium text-gray-500">Recent Sales</h3>
    <ul class="mt-2 space-y-2">
        @forelse($this->getSales() as $sale)
            <li class="flex justify-between">
                <span>{{ $sale->sale_no ?? $sale->invoice_no ?? '#' . $sale->id }}</span>
                <span class="text-sm">{{ number_format($sale->total ?? $sale->total_amount ?? 0, 2) }}</span>
            </li>
        @empty
            <li class="text-sm text-gray-500">No recent sales.</li>
        @endforelse
    </ul>
</div>
