<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ResetDatabase extends Command
{
    protected $signature = 'db:reset';
    protected $description = 'Reset database and seed with fresh data';

    public function handle(): int
    {
        if (!$this->confirm('Bu işlem tüm verileri silecek. Devam etmek istiyor musunuz?')) {
            $this->info('İşlem iptal edildi.');
            return self::SUCCESS;
        }

        $this->info('🔄 Veritabanı sıfırlanıyor...');
        $this->call('migrate:fresh', ['--seed' => true]);

        $this->newLine();
        $this->info('✅ Veritabanı başarıyla sıfırlandı!');
        $this->info('📧 Admin Email: admin@ecommerce.local');
        $this->info('🔑 Password: password');

        return self::SUCCESS;
    }
}
