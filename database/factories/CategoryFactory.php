<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'type' => Category::TYPE_PRODUCT,
            'description' => fake()->sentence(),
            'icon' => 'sparkles',
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }

    public function service(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => Category::TYPE_SERVICE,
        ]);
    }

    public function product(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => Category::TYPE_PRODUCT,
        ]);
    }
}
