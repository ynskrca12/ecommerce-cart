<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;

class ProductFactory extends Factory
{
    protected $model = Product::class;
    public function definition(): array
    {
        $productNames = [
            'MacBook Pro 14"',
            'iPhone 15 Pro',
            'iPad Air',
            'AirPods Pro',
            'Apple Watch Series 9',
            'Samsung Galaxy S24',
            'Sony WH-1000XM5',
            'Dell XPS 15',
            'Logitech MX Master 3S',
            'Canon EOS R6',
            'Nike Air Max',
            'Adidas Ultraboost',
            'The North Face Jacket',
            'Levi\'s 501 Jeans',
            'Ray-Ban Sunglasses',
            'Kindle Paperwhite',
            'PlayStation 5',
            'Xbox Series X',
            'Nintendo Switch OLED',
            'JBL Charge 5'
        ];

        return [
            'name' => fake()->unique()->randomElement($productNames),
            'description' => fake()->paragraph(3),
            'price' => fake()->randomFloat(2, 99, 2999),
            'stock_quantity' => fake()->numberBetween(5, 100),
            'image' => 'https://placehold.co/400x400/png?text=' . urlencode('Product'),
            'is_active' => true,
            'low_stock_threshold' => 10,
        ];
    }

    // Düşük stoklu ürün
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => fake()->numberBetween(1, 9),
        ]);
    }

    // Stokta yok
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => 0,
        ]);
    }
}
