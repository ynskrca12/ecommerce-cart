<?php

namespace App\Console\Commands;

use App\Jobs\LowStockNotification;
use App\Models\Product;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    protected $signature = 'stock:check-low';
    protected $description = 'Check for low stock products and send notifications';

    public function handle(): int
    {
        $this->info('Checking for low stock products...');

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->where('stock_quantity', '>', 0)
            ->get();

        if ($lowStockProducts->isEmpty()) {
            $this->info('No low stock products found');
            return self::SUCCESS;
        }

        $this->warn("Found {$lowStockProducts->count()} low stock products:");

        $this->table(
            ['ID', 'Product Name', 'Stock', 'Threshold'],
            $lowStockProducts->map(fn($p) => [$p->id, $p->name, $p->stock_quantity, $p->low_stock_threshold])
        );

        $bar = $this->output->createProgressBar($lowStockProducts->count());
        $bar->start();

        foreach ($lowStockProducts as $product) {
            LowStockNotification::dispatch($product);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Dispatched {$lowStockProducts->count()} low stock notification jobs");

        return self::SUCCESS;
    }
}
