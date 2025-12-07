<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class CartIcon extends Component
{
    public $itemCount = 0;

    public function mount()
    {
        $this->updateCartCount();
    }

    #[On('cart-updated')]
    public function updateCartCount()
    {
        if (auth()->check()) {
            $cart = auth()->user()->cart;
            $this->itemCount = $cart ? $cart->totalItems() : 0;
        } else {
            $this->itemCount = 0;
        }
    }

    public function render()
    {
        return view('livewire.cart-icon');
    }
}
