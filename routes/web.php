<?php

use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\OrderConfirmationController;
use App\Http\Controllers\Storefront\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('san-pham/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('gio-hang/them', [CartController::class, 'add'])->name('cart.add');
Route::patch('gio-hang/cap-nhat', [CartController::class, 'update'])->name('cart.update');
Route::delete('gio-hang/xoa', [CartController::class, 'remove'])->name('cart.remove');

Route::get('thanh-toan', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('don-hang/{order:order_number}', [OrderConfirmationController::class, 'show'])->name('order.confirmation');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'admin.dashboard')
        ->middleware('role:admin|warehouse|sales')
        ->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::view('products', 'admin.products')
            ->middleware('role:admin')
            ->name('products');

        Route::view('stock', 'admin.stock')
            ->middleware('role:admin|warehouse')
            ->name('stock');

        Route::view('recipes', 'admin.recipes')
            ->middleware('role:admin|warehouse')
            ->name('recipes');

        Route::view('orders', 'admin.orders')
            ->middleware('role:admin|warehouse|sales')
            ->name('orders');
    });
});

require __DIR__.'/auth.php';
