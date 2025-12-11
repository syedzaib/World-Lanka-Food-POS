<div class="filament-widget p-4">
    <h3 class="text-sm font-medium text-gray-500">Low Stock Products</h3>
    <ul class="mt-2 space-y-2">
        @forelse($this->getLowStock() as $item)
            <li class="flex justify-between">
                <span>{{ $item['name'] }} <small class="text-xs text-gray-500">({{ $item['location'] }})</small></span>
                <span class="text-sm">{{ $item['quantity'] }} / {{ $item['threshold'] }}</span>
            </li>
        @empty
            <li class="text-sm text-gray-500">No low-stock products.</li>
        @endforelse
    </ul>
</div>
