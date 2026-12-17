<?php

namespace Database\Factories;

use App\Models\HomepageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomepageSectionFactory extends Factory
{
    /** @extends Factory<HomepageSection> */
    public function definition(): array
    {
        return [
            'section_key' => fake()->unique()->slug(),
            'heading' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(),
            'is_visible' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function section(string $key, string $heading, int $sortOrder, bool $visible = true): static
    {
        return $this->state(fn (array $attributes) => [
            'section_key' => $key,
            'heading' => $heading,
            'sort_order' => $sortOrder,
            'is_visible' => $visible,
        ]);
    }
}
