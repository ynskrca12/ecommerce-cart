<?php

namespace App\Jobs;

use App\Mail\DailySalesReportMail;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DailySalesReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;
    public $backoff = [30, 60, 120];

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $today = Carbon::today();
            $yesterday = Carbon::yesterday();

            // Dünün siparişlerini getir
            $orders = Order::whereDate('created_at', $yesterday)
                ->with(['items.product', 'user'])
                ->get();

            // Eğer hiç sipariş yoksa rapor gönderme
            if ($orders->isEmpty()) {
                Log::info('No orders found for daily sales report', [
                    'date' => $yesterday->format('Y-m-d')
                ]);
                return;
            }

            // İstatistikleri hesapla
            $stats = [
                'date' => $yesterday->format('d.m.Y'),
                'total_orders' => $orders->count(),
                'total_revenue' => $orders->sum('total_amount'),
                'total_items_sold' => $orders->sum(function ($order) {
                    return $order->items->sum('quantity');
                }),
                'average_order_value' => $orders->avg('total_amount'),
                'orders' => $orders,
                'top_products' => $this->getTopProducts($orders),
                'status_breakdown' => $this->getStatusBreakdown($orders),
            ];

            // Admin kullanıcıyı bul
            $admin = User::where('email', 'admin@ecommerce.local')->first();

            if (!$admin) {
                Log::warning('Admin user not found for daily sales report');
                return;
            }

            // E-posta gönder
            Mail::to($admin->email)->send(new DailySalesReportMail($stats));

            Log::info('Daily sales report sent successfully', [
                'date' => $yesterday->format('Y-m-d'),
                'total_orders' => $stats['total_orders'],
                'total_revenue' => $stats['total_revenue'],
                'admin_email' => $admin->email
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send daily sales report', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * En çok satan ürünleri getir
     */
    private function getTopProducts($orders)
    {
        $products = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $productId = $item->product_id;

                if (!isset($products[$productId])) {
                    $products[$productId] = [
                        'name' => $item->product_name,
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }

                $products[$productId]['quantity'] += $item->quantity;
                $products[$productId]['revenue'] += $item->subtotal;
            }
        }

        // Miktara göre sırala ve ilk 5'i al
        usort($products, function ($a, $b) {
            return $b['quantity'] - $a['quantity'];
        });

        return array_slice($products, 0, 5);
    }

    /**
     * Sipariş durum dağılımını getir
     */
    private function getStatusBreakdown($orders)
    {
        return [
            'pending' => $orders->where('status', 'pending')->count(),
            'processing' => $orders->where('status', 'processing')->count(),
            'completed' => $orders->where('status', 'completed')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Daily sales report job failed after all retries', [
            'error' => $exception->getMessage()
        ]);
    }
}
