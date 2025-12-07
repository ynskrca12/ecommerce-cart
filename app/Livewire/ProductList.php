<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'name';
    public $sortDirection = 'asc';

    protected $queryString = ['search', 'sortBy', 'sortDirection'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortByColumn($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function addToCart($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $product = Product::findOrFail($productId);

        // Stok kontrolü
        if (!$product->isInStock()) {
            session()->flash('error', 'Bu ürün stokta yok!');
            return;
        }

        // Kullanıcının sepetini getir veya oluştur
        $cart = auth()->user()->getOrCreateCart();

        // Sepette ürün var mı kontrol et
        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            // Stok kontrolü
            if (!$product->isInStock($cartItem->quantity + 1)) {
                session()->flash('error', 'Yeterli stok yok!');
                return;
            }

            $cartItem->increment('quantity');
            session()->flash('success', 'Ürün miktarı güncellendi!');
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => 1,
                'price' => $product->price
            ]);
            session()->flash('success', 'Ürün sepete eklendi!');
        }

        // CartIcon component'ini güncelle
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(12);

        return view('livewire.product-list', [
            'products' => $products
        ]);
    }
}
