<div class="filament-widget p-4">
    <h3 class="text-sm font-medium text-gray-500">Fast Moving Products (30d)</h3>
    <ul class="mt-2 space-y-2">
        @forelse($this->getProducts() as $p)
            <li class="flex justify-between">
                <span>{{ $p->name }}</span>
                <span class="text-sm">{{ $p->total_qty }}</span>
            </li>
        @empty
            <li class="text-sm text-gray-500">No data.</li>
        @endforelse
    </ul>
</div>

