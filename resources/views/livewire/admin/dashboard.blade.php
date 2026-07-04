<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <div class="text-sm text-gray-500">Đơn hàng hôm nay</div>
                <div class="text-3xl font-bold text-blue-700">{{ $todayOrderCount }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <div class="text-sm text-gray-500">Đơn đang xử lý</div>
                <div class="text-3xl font-bold text-amber-600">{{ $pendingOrderCount }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <div class="text-sm text-gray-500">Sản phẩm sắp hết hàng</div>
                <div class="text-3xl font-bold text-red-600">{{ $lowStockCount }}</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Số lượng đơn hàng 7 ngày gần đây</h3>
            <canvas id="ordersChart" height="90"></canvas>
        </div>
    </div>

    @script
    <script>
        new Chart(document.getElementById('ordersChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Số đơn',
                    data: @json($chartData),
                    backgroundColor: '#2563eb',
                }],
            },
            options: {
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            },
        });
    </script>
    @endscript
</div>
