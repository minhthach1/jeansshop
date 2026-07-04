<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderWorkflowService
{
    /**
     * Ordered pipeline used to decide whether stock should be deducted
     * when an order first reaches the "packing" stage.
     */
    private const PIPELINE = ['new', 'confirmed', 'packing', 'shipping', 'completed'];

    public function transitionTo(Order $order, string $toStatus, ?User $actor = null): Order
    {
        if (! in_array($toStatus, Order::STATUSES, true)) {
            throw new InvalidArgumentException("Trạng thái không hợp lệ: {$toStatus}");
        }

        $fromStatus = $order->status;

        DB::transaction(function () use ($order, $fromStatus, $toStatus, $actor) {
            if ($toStatus === 'packing' && $fromStatus !== 'packing') {
                $this->deductStockForOrder($order, $actor);
            }

            $order->update(['status' => $toStatus]);

            $order->statusHistories()->create([
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'user_id' => $actor?->id,
            ]);
        });

        return $order->fresh();
    }

    private function deductStockForOrder(Order $order, ?User $actor): void
    {
        foreach ($order->items as $item) {
            $stock = $item->variant->stock;

            if ($stock) {
                $stock->decrement('quantity', $item->quantity);
            }

            StockMovement::create([
                'product_variant_id' => $item->product_variant_id,
                'type' => 'out',
                'quantity' => $item->quantity,
                'note' => "Xuất kho cho đơn hàng {$order->order_number}",
                'user_id' => $actor?->id,
            ]);
        }
    }
}
