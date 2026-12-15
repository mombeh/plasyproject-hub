<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'excerpt' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'featured_image' => null,
            'gallery' => null,
            'category' => fake()->randomElement(['Consulting', 'Training', 'Operations', 'Technology']),
            'technologies' => fake()->randomElements(['Trello', 'Google Workspace', 'Canva', 'Microsoft Excel'], 2),
            'problem' => fake()->paragraph(),
            'objectives' => fake()->paragraph(),
            'approach' => fake()->paragraph(),
            'responsibilities' => fake()->paragraph(),
            'results' => fake()->paragraph(),
            'lessons_learned' => null,
            'live_url' => null,
            'github_url' => null,
            'external_url' => null,
            'status' => 'draft',
            'is_featured' => false,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
