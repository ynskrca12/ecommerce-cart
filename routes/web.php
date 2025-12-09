<?php

use App\Livewire\ProductList;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ProductManagement;
use App\Livewire\Admin\OrderManagement;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/products', ProductList::class)->name('products.index');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', Cart::class)->name('cart.index');
    Route::get('/checkout', Checkout::class)->name('checkout.index');

    Route::get('/orders/{order}', function ($order) {
        return view('orders.show', ['order' => \App\Models\Order::findOrFail($order)]);
    })->name('orders.show');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/products', ProductManagement::class)->name('products');
    Route::get('/orders', OrderManagement::class)->name('orders');
});

require __DIR__.'/auth.php';
