<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin kullanıcı
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ecommerce.local',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Test kullanıcısı
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Ekstra kullanıcılar
        User::factory(5)->create();

        $this->command->info('✅ Admin ve test kullanıcıları oluşturuldu!');
        $this->command->info('📧 Email: admin@ecommerce.local');
        $this->command->info('🔑 Password: password');
    }
}
