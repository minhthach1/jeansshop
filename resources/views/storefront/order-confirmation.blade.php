<x-storefront-layout>
    <div class="bg-white rounded-lg shadow-sm p-8 max-w-2xl mx-auto text-center">
        <h1 class="text-2xl font-bold text-green-700">Đặt hàng thành công!</h1>
        <p class="mt-2 text-gray-600">Mã đơn hàng của bạn là</p>
        <p class="text-xl font-mono font-semibold mt-1">{{ $order->order_number }}</p>

        <ul class="mt-6 divide-y divide-gray-100 text-sm text-left">
            @foreach ($order->items as $item)
                <li class="py-2 flex justify-between">
                    <span>{{ $item->variant->product->name }} ({{ $item->variant->wash_name }}/{{ $item->variant->size }}) x{{ $item->quantity }}</span>
                    <span>{{ number_format($item->unit_price * $item->quantity) }}đ</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-4 pt-4 border-t font-semibold flex justify-between text-left">
            <span>Tổng cộng</span>
            <span>{{ number_format($order->total) }}đ</span>
        </div>

        <p class="mt-6 text-sm text-gray-500">
            Giao đến: {{ $order->customer_address }}<br>
            Liên hệ: {{ $order->customer_phone }}
        </p>

        <a href="{{ route('home') }}" class="inline-block mt-6 text-blue-600 hover:underline">Tiếp tục mua sắm</a>
    </div>
</x-storefront-layout>
