<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    /** @extends Factory<Service> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'user_id' => null,
            'service_category_id' => null,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1000, 9999),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'cover_image' => null,
            'sort_order' => 0,
            'what_offers' => fake()->paragraph(),
            'problems_addressed' => fake()->paragraph(),
            'target_audience' => fake()->paragraph(),
            'included' => fake()->paragraph(),
            'deliverables' => fake()->paragraph(),
            'requirements' => fake()->paragraph(),
            'estimated_duration' => '2 hours',
            'technologies' => null,
            'starting_price' => null,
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
