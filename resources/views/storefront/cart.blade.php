<x-storefront-layout>
    <h1 class="text-2xl font-bold mb-6">Giỏ hàng</h1>

    @if ($items->isEmpty())
        <p class="text-gray-500">Giỏ hàng đang trống. <a href="{{ route('home') }}" class="text-blue-600 hover:underline">Tiếp tục mua sắm</a>.</p>
    @else
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sản phẩm</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đơn giá</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số lượng</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                {{ $item['variant']->product->name }}
                                <div class="text-xs text-gray-500">{{ $item['variant']->wash_name }} / {{ $item['variant']->size }}</div>
                            </td>
                            <td class="px-4 py-3">{{ number_format($item['variant']->price) }}đ</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="20" class="w-20 rounded-md border-gray-300 text-sm">
                                    <button type="submit" class="text-xs text-blue-600 hover:underline">Cập nhật</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 font-medium">{{ number_format($item['subtotal']) }}đ</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="variant_id" value="{{ $item['variant']->id }}">
                                    <button type="submit" class="text-xs text-red-500 hover:underline">Xoá</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end items-center gap-6">
            <span class="text-lg font-semibold">Tổng cộng: {{ number_format($total) }}đ</span>
            <a href="{{ route('checkout.create') }}" class="bg-blue-700 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-800">
                Tiến hành đặt hàng
            </a>
        </div>
    @endif
</x-storefront-layout>
