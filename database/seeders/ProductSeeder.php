<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // normal
        Product::factory(15)->create();

        // low stock
        Product::factory(3)->lowStock()->create();

        // out of stock
        Product::factory(2)->outOfStock()->create();

        $this->command->info('✅ 20 adet ürün oluşturuldu!');
        $this->command->info('   - 15 normal stoklu');
        $this->command->info('   - 3 düşük stoklu');
        $this->command->info('   - 2 stokta olmayan');
    }
}
