<x-storefront-layout>
    <a href="{{ route('home') }}" class="text-sm text-blue-600 hover:underline">&larr; Quay lại</a>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="h-80 bg-gradient-to-br from-blue-100 to-blue-300 rounded-lg flex items-center justify-center">
            <span class="text-blue-800 font-semibold text-xl text-center px-4">{{ $product->name }}</span>
        </div>

        <div>
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <p class="text-gray-500 mt-2">{{ $product->description }}</p>
            <p class="text-2xl font-bold text-blue-700 mt-4">{{ number_format($product->base_price) }}đ</p>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn wash / size</label>
                    <select name="variant_id" class="w-full rounded-md border-gray-300" required>
                        @foreach ($product->variants as $variant)
                            <option value="{{ $variant->id }}" @disabled(($variant->stock->quantity ?? 0) < 1)>
                                {{ $variant->wash_name }} / {{ $variant->size }}
                                — {{ number_format($variant->price) }}đ
                                @if (($variant->stock->quantity ?? 0) < 1) (Hết hàng) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng</label>
                    <input type="number" name="quantity" value="1" min="1" max="20" class="w-24 rounded-md border-gray-300">
                </div>
                <button type="submit" class="bg-blue-700 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-800">
                    Thêm vào giỏ hàng
                </button>
            </form>
        </div>
    </div>
</x-storefront-layout>
