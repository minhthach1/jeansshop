<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with(['variants.stock'])
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->get();

        return view('storefront.home', compact('products'));
    }
}
