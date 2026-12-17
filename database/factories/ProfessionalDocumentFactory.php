<?php

namespace Database\Factories;

use App\Models\ProfessionalDocument;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProfessionalDocumentFactory extends Factory
{
    /** @extends Factory<ProfessionalDocument> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);
        $type = fake()->randomElement(array_keys(ProfessionalDocument::documentTypes()));

        return [
            'user_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->optional()->paragraph(),
            'document_type' => $type,
            'file_path' => 'professional-documents/placeholder.pdf',
            'original_filename' => 'document-'.$title.'.pdf',
            'file_type' => 'pdf',
            'file_size' => fake()->numberBetween(100000, 5000000),
            'is_primary_cv' => false,
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 100),
            'status' => 'draft',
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

    public function primaryCv(): static
    {
        return $this->state(fn (array $attributes) => [
            'document_type' => 'cv',
            'is_primary_cv' => true,
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function type(string $type): static
    {
        return $this->state(fn (array $attributes) => [
            'document_type' => $type,
        ]);
    }
}
