<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\DailySalesReport;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new DailySalesReport)
    ->dailyAt('20:00')
    ->timezone('Europe/Istanbul')
    ->name('daily-sales-report');

// low stock check
Schedule::command('stock:check-low')
    ->hourly()
    ->timezone('Europe/Istanbul')
    ->withoutOverlapping()
    ->name('low-stock-check');

// remove Failed jobs
Schedule::command('queue:prune-failed --hours=168')
    ->weekly()
    ->sundays()
    ->at('02:00')
    ->name('prune-failed-jobs');
