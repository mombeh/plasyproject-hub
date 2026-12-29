<?php

namespace Database\Factories;

use App\Models\LearningResource;
use Illuminate\Database\Eloquent\Factories\Factory;

class LearningResourceFactory extends Factory
{
    /** @extends Factory<LearningResource> */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'course_id' => null,
            'lesson_id' => null,
            'course_category_id' => null,
            'resource_category_id' => null,
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'file_path' => 'learning-resources/guide.pdf',
            'external_url' => null,
            'original_filename' => 'guide.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'sort_order' => 0,
            'status' => 'draft',
            'resource_type' => 'learning',
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    public function general(): static
    {
        return $this->state(fn (array $attributes) => [
            'resource_type' => 'general',
        ]);
    }

    public function learning(): static
    {
        return $this->state(fn (array $attributes) => [
            'resource_type' => 'learning',
        ]);
    }
}
