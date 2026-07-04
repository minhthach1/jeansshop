<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-start">
            @foreach ($columns as $status)
                <div class="bg-gray-50 rounded-lg p-3">
                    <h3 class="font-semibold text-sm text-gray-600 mb-3">
                        {{ \App\Livewire\Admin\OrderBoard::STATUS_LABELS[$status] }}
                        <span class="text-gray-400">({{ ($orders[$status] ?? collect())->count() }})</span>
                    </h3>
                    <div class="space-y-3">
                        @forelse ($orders[$status] ?? [] as $order)
                            <div class="bg-white rounded-md shadow-sm p-3 text-sm">
                                <div class="font-medium">{{ $order->order_number }}</div>
                                <div class="text-gray-500">{{ $order->customer_name }}</div>
                                <div class="text-gray-500">{{ number_format($order->total) }}đ</div>
                                <ul class="text-xs text-gray-400 mt-1">
                                    @foreach ($order->items as $item)
                                        <li>{{ $item->variant->product->name }} ({{ $item->variant->wash_name }}/{{ $item->variant->size }}) x{{ $item->quantity }}</li>
                                    @endforeach
                                </ul>
                                <div class="mt-2 flex gap-2">
                                    @if (isset(\App\Livewire\Admin\OrderBoard::NEXT_STATUS[$status]))
                                        <button wire:click="advance({{ $order->id }})" class="text-xs bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">
                                            &rarr; {{ \App\Livewire\Admin\OrderBoard::STATUS_LABELS[\App\Livewire\Admin\OrderBoard::NEXT_STATUS[$status]] }}
                                        </button>
                                    @endif
                                    @if (! in_array($status, ['completed', 'cancelled']))
                                        <button wire:click="cancel({{ $order->id }})" wire:confirm="Huỷ đơn này?" class="text-xs text-red-500 hover:underline">Huỷ</button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-xs text-gray-400">Không có đơn</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
