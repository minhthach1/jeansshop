<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderConfirmationController extends Controller
{
    public function show(Order $order)
    {
        $order->load('items.variant.product');

        return view('storefront.order-confirmation', compact('order'));
    }
}
