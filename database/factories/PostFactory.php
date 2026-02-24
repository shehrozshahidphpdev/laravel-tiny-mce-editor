<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['technology', 'food', 'fashion', 'vehicles']),
            'title' => fake()->sentence(),
            'status' => fake()->randomElement(['published', 'not_published']);
            'content' =>
        ];
    }
}
