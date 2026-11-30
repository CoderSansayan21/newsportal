<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(8), '.');

        return [
            'category_id' => Category::factory(),
            'author_id' => Author::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(18),
            'body' => implode("\n\n", fake()->paragraphs(5)),
            'image' => 'https://picsum.photos/seed/'.Str::slug($title).'/1200/675',
            'status' => ArticleStatus::Published,
            'is_featured' => false,
            'is_breaking' => false,
            'on_homepage' => true,
            'published_at' => fake()->dateTimeBetween('-30 days', '-1 hour'),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => ArticleStatus::Draft, 'published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['published_at' => now()->addDays(2)]);
    }
}
