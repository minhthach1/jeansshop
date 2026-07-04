<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Stock;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));

        $ordersByDay = Order::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartLabels = $days->map(fn ($day) => $day->format('d/m'));
        $chartData = $days->map(fn ($day) => (int) ($ordersByDay[$day->toDateString()] ?? 0));

        return view('livewire.admin.dashboard', [
            'todayOrderCount' => Order::whereDate('created_at', Carbon::today())->count(),
            'pendingOrderCount' => Order::whereIn('status', ['new', 'confirmed', 'packing'])->count(),
            'lowStockCount' => Stock::whereColumn('quantity', '<=', 'low_stock_threshold')->count(),
            'chartLabels' => $chartLabels->values()->all(),
            'chartData' => $chartData->values()->all(),
        ]);
    }
}
