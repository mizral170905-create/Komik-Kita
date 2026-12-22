<?php

namespace Database\Factories;

use App\Enums\ComicStatus;
use App\Models\Category;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Comic>
 */
class ComicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => User::factory()->creator(),
            'category_id' => Category::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'synopsis' => fake()->paragraph(),
            'cover_path' => null,
            'status' => ComicStatus::Ongoing,
            'is_published' => true,
            'views_count' => fake()->numberBetween(0, 5000),
            'likes_count' => 0,
            'bookmarks_count' => 0,
            'comments_count' => 0,
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
