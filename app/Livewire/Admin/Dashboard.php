<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public $stats = [];
    public $recentOrders = [];
    public $lowStockProducts = [];
    public $salesChart = [];

    public function mount()
    {
        $this->loadStats();
        $this->loadRecentOrders();
        $this->loadLowStockProducts();
        $this->loadSalesChart();
    }

    private function loadStats()
    {
        $this->stats = [
            'total_revenue' => Order::sum('total_amount'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'today_revenue' => Order::whereDate('created_at', today())->sum('total_amount'),
            'today_orders' => Order::whereDate('created_at', today())->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock_count' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
        ];
    }

    private function loadRecentOrders()
    {
        $this->recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();
    }

    private function loadLowStockProducts()
    {
        $this->lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('is_active', true)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();
    }

    private function loadSalesChart()
    {
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date' => $date->format('d.m'),
                'revenue' => Order::whereDate('created_at', $date)->sum('total_amount'),
                'orders' => Order::whereDate('created_at', $date)->count(),
            ];
        });

        $this->salesChart = $last7Days;
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
