<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Jobs\LowStockNotification;

class Checkout extends Component
{
    public $cart;
    public $agreedToTerms = false;

    public function mount()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->cart = auth()->user()->cart()->with('items.product')->first();

        // Sepet boşsa anasayfaya yönlendir
        if (!$this->cart || $this->cart->items->isEmpty()) {
            session()->flash('error', 'Sepetiniz boş!');
            return redirect()->route('products.index');
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'agreedToTerms' => 'accepted'
        ], [
            'agreedToTerms.accepted' => 'Sipariş vermek için şartları kabul etmelisiniz.'
        ]);

        // Stok kontrolü
        foreach ($this->cart->items as $item) {
            if (!$item->product->isInStock($item->quantity)) {
                session()->flash('error', $item->product->name . ' için yeterli stok yok!');
                return;
            }
        }

        DB::beginTransaction();

        try {
            // Sipariş oluştur
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $this->cart->totalAmount(),
                'status' => 'pending'
            ]);

            // Sipariş kalemlerini oluştur ve stok düş
            foreach ($this->cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'subtotal' => $cartItem->subtotal()
                ]);

                // Stok düş
                $cartItem->product->decrementStock($cartItem->quantity);

                // Düşük stok kontrolü - Job tetiklenecek (sonraki adımda)
                if ($cartItem->product->isLowStock()) {
                    LowStockNotification::dispatch($cartItem->product);
                }
            }

            // Sepeti temizle
            $this->cart->items()->delete();

            DB::commit();

            session()->flash('success', 'Siparişiniz başarıyla oluşturuldu! Sipariş No: ' . $order->order_number);

            $this->dispatch('cart-updated');

            return redirect()->route('orders.show', $order);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Sipariş oluşturulurken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
