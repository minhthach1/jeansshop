<x-storefront-layout>
    <h1 class="text-2xl font-bold mb-6">Sản phẩm</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="block bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="h-56 bg-gradient-to-br from-blue-100 to-blue-300 flex items-center justify-center">
                    <span class="text-blue-800 font-semibold text-center px-4">{{ $product->name }}</span>
                </div>
                <div class="p-4">
                    <h2 class="font-semibold text-gray-800">{{ $product->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $product->variants->count() }} biến thể</p>
                    <p class="mt-1 font-bold text-blue-700">{{ number_format($product->base_price) }}đ</p>
                </div>
            </a>
        @empty
            <p class="text-gray-500 col-span-full">Chưa có sản phẩm nào.</p>
        @endforelse
    </div>
</x-storefront-layout>
