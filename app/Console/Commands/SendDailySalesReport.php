<?php

namespace App\Console\Commands;

use App\Jobs\DailySalesReport;
use Illuminate\Console\Command;

class SendDailySalesReport extends Command
{
    protected $signature = 'report:daily-sales';
    protected $description = 'Send daily sales report to admin';

    public function handle(): int
    {
        $this->info('Starting daily sales report generation...');

        try {
            DailySalesReport::dispatch();
            $this->info('Daily sales report job dispatched successfully!');
            $this->info('Email will be sent shortly...');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
