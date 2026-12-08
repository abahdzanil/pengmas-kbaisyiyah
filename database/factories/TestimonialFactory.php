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
            'name' => fake()->name(),
            'role' => 'Wali Murid',
            'content' => fake()->sentence(20),
            'photo_path' => null,
            'sort_order' => fake()->numberBetween(1, 20),
            'status' => 'published',
        ];
    }
}
