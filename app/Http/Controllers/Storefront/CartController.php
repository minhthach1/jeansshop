<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('storefront.cart', [
            'items' => $cart->items(),
            'total' => $cart->total(),
        ]);
    }

    public function add(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        $variant = ProductVariant::with('stock')->findOrFail($data['variant_id']);

        if (($variant->stock?->quantity ?? 0) < $data['quantity']) {
            return back()->with('error', 'Sản phẩm không đủ số lượng tồn kho.');
        }

        $cart->add((int) $data['variant_id'], (int) $data['quantity']);

        return back()->with('status', 'Đã thêm vào giỏ hàng.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $cart->update($data['variant_id'], $data['quantity']);

        return back();
    }

    public function remove(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => 'required|integer',
        ]);

        $cart->remove($data['variant_id']);

        return back();
    }
}
