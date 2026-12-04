<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = Str::title(fake()->words(3, true));

        return [
            'category_id' => Category::factory()->product(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'price' => fake()->numberBetween(50, 950) * 1000,
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'specifications' => "Material: Premium Grade\nGaransi: 7 Hari Tukar Baru",
            'additional_info' => 'Dikirim aman menggunakan bubble wrap berlapis.',
            'shopee_url' => 'https://shopee.co.id/product-'.fake()->numberBetween(10000, 99999),
            'is_featured' => false,
            'is_available' => true,
        ];
    }
}
