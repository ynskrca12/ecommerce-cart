<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = 'all';
    public $editingProduct = null;

    // Form fields
    public $name = '';
    public $description = '';
    public $price = '';
    public $stock_quantity = '';
    public $low_stock_threshold = 10;
    public $is_active = true;

    protected $queryString = ['search', 'filterStatus'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function editProduct($productId)
    {
        $this->editingProduct = Product::findOrFail($productId);
        $this->name = $this->editingProduct->name;
        $this->description = $this->editingProduct->description;
        $this->price = $this->editingProduct->price;
        $this->stock_quantity = $this->editingProduct->stock_quantity;
        $this->low_stock_threshold = $this->editingProduct->low_stock_threshold;
        $this->is_active = $this->editingProduct->is_active;
    }

    public function updateProduct()
    {
        $this->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        $this->editingProduct->update([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'low_stock_threshold' => $this->low_stock_threshold,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Ürün başarıyla güncellendi!');
        $this->cancelEdit();
    }

    public function cancelEdit()
    {
        $this->reset(['editingProduct', 'name', 'description', 'price', 'stock_quantity', 'low_stock_threshold', 'is_active']);
    }

    public function toggleStatus($productId)
    {
        $product = Product::findOrFail($productId);
        $product->update(['is_active' => !$product->is_active]);

        session()->flash('success', 'Ürün durumu güncellendi!');
    }

    public function deleteProduct($productId)
    {
        Product::findOrFail($productId)->delete();
        session()->flash('success', 'Ürün silindi!');
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterStatus !== 'all', function ($query) {
                if ($this->filterStatus === 'active') {
                    $query->where('is_active', true);
                } elseif ($this->filterStatus === 'inactive') {
                    $query->where('is_active', false);
                } elseif ($this->filterStatus === 'low_stock') {
                    $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
                }
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.product-management', [
            'products' => $products
        ]);
    }
}
