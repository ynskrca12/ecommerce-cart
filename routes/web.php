<?php

use App\Livewire\ProductList;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use Illuminate\Support\Facades\Route;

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

require __DIR__.'/auth.php';
