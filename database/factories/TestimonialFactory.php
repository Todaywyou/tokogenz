<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_name' => fake()->name(),
            'customer_role' => fake()->randomElement(['Mahasiswa', 'Content Creator', 'Founder UMKM', 'UI/UX Enthusiast']),
            'avatar' => null,
            'rating' => 5,
            'service_or_product' => 'Jasa Desain',
            'content' => fake()->paragraph(),
            'is_active' => true,
            'sort_order' => 1,
        ];
    }
}
