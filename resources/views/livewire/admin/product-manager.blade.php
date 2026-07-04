<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($editingProductId !== null)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <form wire:submit="saveProduct" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Tên sản phẩm</label>
                            <input type="text" wire:model="name" class="mt-1 w-full rounded-md border-gray-300">
                            @error('name') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Danh mục</label>
                            <input type="text" wire:model="category" class="mt-1 w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Giá gốc (đ)</label>
                            <input type="number" wire:model="basePrice" class="mt-1 w-full rounded-md border-gray-300">
                            @error('basePrice') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                            <textarea wire:model="description" rows="2" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                        </div>
                        <div class="md:col-span-4 flex gap-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Lưu</button>
                            <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-md text-sm text-gray-600 hover:bg-gray-100">Huỷ</button>
                        </div>
                    </form>
                </div>
            @else
                <button wire:click="newProduct" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">+ Thêm sản phẩm</button>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Danh mục</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá gốc</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biến thể</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                                <td class="px-4 py-3">{{ $product->category }}</td>
                                <td class="px-4 py-3">{{ number_format($product->base_price) }}đ</td>
                                <td class="px-4 py-3">{{ $product->variants->count() }}</td>
                                <td class="px-4 py-3">
                                    <button wire:click="toggleActive({{ $product->id }})" class="text-xs px-2 py-1 rounded {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">
                                        {{ $product->is_active ? 'Đang bán' : 'Ẩn' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-right space-x-3">
                                    <button wire:click="manageVariants({{ $product->id }})" class="text-sm text-blue-600 hover:underline">Biến thể</button>
                                    <button wire:click="editProduct({{ $product->id }})" class="text-sm text-blue-600 hover:underline">Sửa</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($variantsForProductId)
                @php($product = $products->firstWhere('id', $variantsForProductId))
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-800">Biến thể của {{ $product->name }}</h3>
                        <button wire:click="closeVariants" class="text-sm text-gray-500 hover:underline">Đóng</button>
                    </div>

                    <ul class="divide-y divide-gray-100 text-sm mb-4">
                        @foreach ($product->variants as $variant)
                            <li class="py-2 flex justify-between items-center">
                                <span>{{ $variant->wash_name }} / {{ $variant->size }} — {{ $variant->sku }} — {{ number_format($variant->price) }}đ</span>
                                <button wire:click="deleteVariant({{ $variant->id }})" wire:confirm="Xoá biến thể này?" class="text-red-500 hover:underline">Xoá</button>
                            </li>
                        @endforeach
                    </ul>

                    <form wire:submit="addVariant" class="flex gap-2 items-end">
                        <div>
                            <label class="block text-xs text-gray-500">Wash</label>
                            <input type="text" wire:model="variantWashName" class="rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Size</label>
                            <input type="text" wire:model="variantSize" class="w-20 rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Giá (đ)</label>
                            <input type="number" wire:model="variantPrice" class="w-32 rounded-md border-gray-300 text-sm">
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded-md text-sm hover:bg-blue-700">+ Thêm</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
