<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sản phẩm</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wash / Size</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tồn kho</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($stocks as $stock)
                            <tr class="{{ $stock->isLowStock() ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-3">{{ $stock->variant->product->name }}</td>
                                <td class="px-4 py-3">{{ $stock->variant->wash_name }} / {{ $stock->variant->size }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $stock->variant->sku }}</td>
                                <td class="px-4 py-3 font-semibold {{ $stock->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $stock->quantity }}
                                    @if ($stock->isLowStock())
                                        <span class="text-xs font-normal text-red-500">(sắp hết)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($adjustingStockId === $stock->id)
                                        <form wire:submit="saveAdjust" class="flex items-center justify-end gap-2">
                                            <input type="number" wire:model="adjustQuantity" placeholder="+/- số lượng" class="w-28 rounded-md border-gray-300 text-sm">
                                            <input type="text" wire:model="adjustNote" placeholder="Ghi chú" class="w-40 rounded-md border-gray-300 text-sm">
                                            <button type="submit" class="text-sm text-white bg-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-700">Lưu</button>
                                            <button type="button" wire:click="cancelAdjust" class="text-sm text-gray-500 px-2">Huỷ</button>
                                        </form>
                                        @error('adjustQuantity') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
                                    @else
                                        <button wire:click="startAdjust({{ $stock->id }})" class="text-sm text-blue-600 hover:underline">Điều chỉnh</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Lịch sử nhập/xuất gần đây</h3>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse ($recentMovements as $movement)
                        <li class="py-2 flex justify-between">
                            <span>
                                <span class="font-medium">{{ $movement->variant->product->name }} ({{ $movement->variant->wash_name }}/{{ $movement->variant->size }})</span>
                                &mdash; {{ $movement->type }} {{ $movement->type === 'out' ? '-' : ($movement->quantity > 0 ? '+' : '') }}{{ $movement->quantity }}
                                @if ($movement->note) <span class="text-gray-500">- {{ $movement->note }}</span> @endif
                            </span>
                            <span class="text-gray-400">{{ $movement->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500">Chưa có lịch sử.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
