<?php

namespace App\Jobs;

use App\Mail\LowStockAlert;
use App\Models\Product;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LowStockNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $product;
    public $tries = 3;
    public $timeout = 60;
    public $backoff = [10, 30, 60]; // Retry delays in seconds

    /**
     * Create a new job instance.
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Admin kullanıcıyı bul (demo için email ile)
            $admin = User::where('email', 'admin@ecommerce.local')->first();

            if (!$admin) {
                Log::warning('Admin user not found for low stock notification', [
                    'product_id' => $this->product->id,
                    'product_name' => $this->product->name
                ]);
                return;
            }

            // E-posta gönder
            Mail::to($admin->email)->send(new LowStockAlert($this->product));

            Log::info('Low stock notification sent successfully', [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'stock_quantity' => $this->product->stock_quantity,
                'admin_email' => $admin->email
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send low stock notification', [
                'product_id' => $this->product->id,
                'error' => $e->getMessage()
            ]);

            throw $e; // Re-throw to trigger retry mechanism
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Low stock notification job failed after all retries', [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'error' => $exception->getMessage()
        ]);
    }
}
