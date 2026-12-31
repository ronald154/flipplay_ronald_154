<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => fake()->unique()->words(3, true),
            'type'        => fake()->randomElement(['anime', 'manga', 'drama', 'light_novel']),
            'genre'       => fake()->randomElement(['Action', 'Adventure', 'Drama', 'Romance', 'Sports']),
            'total_parts' => fake()->numberBetween(1, 200),
            'status'      => fake()->randomElement(['ongoing', 'completed', 'upcoming']),
            'description' => fake()->sentence(),
        ];
    }
}
