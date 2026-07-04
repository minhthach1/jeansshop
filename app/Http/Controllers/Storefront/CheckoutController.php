<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Cart $cart)
    {
        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('storefront.checkout', [
            'items' => $items,
            'total' => $cart->total(),
        ]);
    }

    public function store(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
        ]);

        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        foreach ($items as $item) {
            $available = $item['variant']->stock?->quantity ?? 0;

            if ($available < $item['quantity']) {
                return redirect()->route('cart.index')
                    ->with('error', "Sản phẩm {$item['variant']->product->name} không đủ tồn kho.");
            }
        }

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create([
                'order_number' => 'DH'.now()->format('Ymd').Str::upper(Str::random(5)),
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'status' => 'new',
                'total' => $items->sum('subtotal'),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_variant_id' => $item['variant']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['variant']->price,
                ]);
            }

            $order->statusHistories()->create([
                'from_status' => null,
                'to_status' => 'new',
            ]);

            return $order;
        });

        $cart->clear();

        return redirect()->route('order.confirmation', $order->order_number);
    }
}
