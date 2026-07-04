<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Services\OrderWorkflowService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderBoard extends Component
{
    public const NEXT_STATUS = [
        'new' => 'confirmed',
        'confirmed' => 'packing',
        'packing' => 'shipping',
        'shipping' => 'completed',
    ];

    public const STATUS_LABELS = [
        'new' => 'Mới đặt',
        'confirmed' => 'Đã xác nhận',
        'packing' => 'Đang đóng gói',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn tất',
        'cancelled' => 'Đã huỷ',
    ];

    public function advance(int $orderId, OrderWorkflowService $workflow): void
    {
        $order = Order::findOrFail($orderId);
        $next = self::NEXT_STATUS[$order->status] ?? null;

        if ($next) {
            $workflow->transitionTo($order, $next, Auth::user());
        }
    }

    public function cancel(int $orderId, OrderWorkflowService $workflow): void
    {
        $order = Order::findOrFail($orderId);
        $workflow->transitionTo($order, 'cancelled', Auth::user());
    }

    public function render()
    {
        $columns = ['new', 'confirmed', 'packing', 'shipping', 'completed'];

        $orders = Order::with(['items.variant.product', 'assignedUser'])
            ->whereIn('status', array_merge($columns, ['cancelled']))
            ->latest()
            ->get()
            ->groupBy('status');

        return view('livewire.admin.order-board', [
            'columns' => $columns,
            'orders' => $orders,
        ]);
    }
}
