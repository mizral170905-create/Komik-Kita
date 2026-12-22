<?php

namespace Database\Factories;

use App\Models\Chapter;
use App\Models\ComicPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComicPage>
 */
class ComicPageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'chapter_id' => Chapter::factory(),
            'image_path' => 'comics/pages/placeholder.svg',
            'page_number' => fake()->numberBetween(1, 30),
        ];
    }
}
