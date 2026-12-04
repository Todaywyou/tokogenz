<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Jasa '.Str::title(fake()->words(3, true));

        return [
            'category_id' => Category::factory()->service(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'thumbnail' => null,
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'price' => fake()->numberBetween(25, 500) * 1000,
            'price_label' => 'Mulai dari',
            'additional_info' => "Estimasi pengerjaan 1-3 hari kerja.\nRevisi fleksibel sesuai kesepakatan.",
            'is_featured' => false,
            'is_available' => true,
        ];
    }
}
