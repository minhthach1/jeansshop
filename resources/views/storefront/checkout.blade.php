<x-storefront-layout>
    <h1 class="text-2xl font-bold mb-6">Đặt hàng</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <form action="{{ route('checkout.store') }}" method="POST" class="bg-white rounded-lg shadow-sm p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Họ tên</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                @error('customer_name') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                @error('customer_phone') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Địa chỉ giao hàng</label>
                <textarea name="customer_address" rows="3" class="mt-1 w-full rounded-md border-gray-300" required>{{ old('customer_address') }}</textarea>
                @error('customer_address') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
            </div>
            <p class="text-sm text-gray-500">Thanh toán: COD hoặc chuyển khoản khi nhận hàng.</p>
            <button type="submit" class="w-full bg-blue-700 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-800">
                Xác nhận đặt hàng
            </button>
        </form>

        <div class="bg-white rounded-lg shadow-sm p-6 h-fit">
            <h2 class="font-semibold text-gray-800 mb-4">Đơn hàng của bạn</h2>
            <ul class="divide-y divide-gray-100 text-sm">
                @foreach ($items as $item)
                    <li class="py-2 flex justify-between">
                        <span>{{ $item['variant']->product->name }} ({{ $item['variant']->wash_name }}/{{ $item['variant']->size }}) x{{ $item['quantity'] }}</span>
                        <span>{{ number_format($item['subtotal']) }}đ</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 pt-4 border-t font-semibold flex justify-between">
                <span>Tổng cộng</span>
                <span>{{ number_format($total) }}đ</span>
            </div>
        </div>
    </div>
</x-storefront-layout>
