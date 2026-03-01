<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => "1",
            'title' => fake()->sentence,
            'slug' => fake()->slug,
            'description' => fake()->paragraph,
            'image' => fake()->imageUrl,
            'location' => fake()->address,
            'start_time' => fake()->dateTimeBetween('+1 days', '+1 month'),
            'end_time' => fake()->dateTimeBetween('+1 month', '+5 month'),
            'max_participants' => fake()->numberBetween(10, 100),
            'max_plus_ones' => fake()->numberBetween(0, 5),
            'is_public' => fake()->boolean(80),
        ];
    }
}
