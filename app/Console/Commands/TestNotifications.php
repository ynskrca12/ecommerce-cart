<?php

namespace App\Console\Commands;

use App\Jobs\DailySalesReport;
use App\Jobs\LowStockNotification;
use App\Models\Product;
use Illuminate\Console\Command;

class TestNotifications extends Command
{
    protected $signature = 'test:notifications {type? : Type (low-stock|daily-report|all)}';
    protected $description = 'Test notification system';

    public function handle(): int
    {
        $type = $this->argument('type') ?? 'all';

        $this->info('Testing Notification System');
        $this->newLine();

        if ($type === 'low-stock' || $type === 'all') {
            $this->testLowStockNotification();
        }

        if ($type === 'daily-report' || $type === 'all') {
            $this->testDailySalesReport();
        }

        $this->newLine();
        $this->info('All tests completed!');
        $this->info('Check your email (or logs if using log driver)');

        return self::SUCCESS;
    }

    private function testLowStockNotification(): void
    {
        $this->info('Testing Low Stock Notification...');

        $product = Product::where('is_active', true)
            ->orderBy('stock_quantity', 'asc')
            ->first();

        if (!$product) {
            $this->error('No products found');
            return;
        }

        $this->table(['Product', 'Stock'], [[$product->name, $product->stock_quantity]]);
        LowStockNotification::dispatch($product);
        $this->info('Low stock notification job dispatched');
    }

    private function testDailySalesReport(): void
    {
        $this->newLine();
        $this->info('Testing Daily Sales Report...');
        DailySalesReport::dispatch();
        $this->info('Daily sales report job dispatched');
    }
}
