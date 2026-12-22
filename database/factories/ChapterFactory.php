<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\Comic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chapter>
 */
class ChapterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'comic_id' => Comic::factory(),
            'title' => fake()->sentence(3),
            'number' => fake()->numberBetween(1, 50),
            'is_published' => true,
            'published_at' => now(),
        ];
    }
}
