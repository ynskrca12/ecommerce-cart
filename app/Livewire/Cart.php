<?php

namespace App\Livewire;

use App\Models\CartItem;
use Livewire\Component;
use Livewire\Attributes\On;

class Cart extends Component
{
    public $cart;

    public function mount()
    {
        $this->loadCart();
    }

    #[On('cart-updated')]
    public function loadCart()
    {
        if (auth()->check()) {
            $this->cart = auth()->user()->cart()->with('items.product')->first();
        }
    }

    public function updateQuantity($cartItemId, $quantity)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        if ($cartItem->cart->user_id !== auth()->id()) {
            session()->flash('error', 'Bu işlem için yetkiniz yok!');
            return;
        }

        if ($quantity < 1) {
            session()->flash('error', 'Miktar en az 1 olmalıdır!');
            return;
        }

        if (!$cartItem->product->isInStock($quantity)) {
            session()->flash('error', 'Yeterli stok yok! Mevcut stok: ' . $cartItem->product->stock_quantity);
            return;
        }

        $cartItem->update(['quantity' => $quantity]);
        $this->loadCart();
        $this->dispatch('cart-updated');

        session()->flash('success', 'Miktar güncellendi!');
    }

    public function increment($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);
        $this->updateQuantity($cartItemId, $cartItem->quantity + 1);
    }

    public function decrement($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        if ($cartItem->quantity > 1) {
            $this->updateQuantity($cartItemId, $cartItem->quantity - 1);
        }
    }

    public function removeItem($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        // Yetki kontrolü
        if ($cartItem->cart->user_id !== auth()->id()) {
            session()->flash('error', 'Bu işlem için yetkiniz yok!');
            return;
        }

        $productName = $cartItem->product->name;
        $cartItem->delete();

        $this->loadCart();
        $this->dispatch('cart-updated');

        session()->flash('success', $productName . ' sepetten çıkarıldı!');
    }

    public function clearCart()
    {
        if ($this->cart) {
            $this->cart->items()->delete();
            $this->loadCart();
            $this->dispatch('cart-updated');

            session()->flash('success', 'Sepet temizlendi!');
        }
    }

    public function render()
    {
        return view('livewire.cart');
    }
}
