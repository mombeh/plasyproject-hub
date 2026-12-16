<?php

namespace Database\Factories;

use App\Models\HomepageSettings;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomepageSettingsFactory extends Factory
{
    /** @extends Factory<HomepageSettings> */
    public function definition(): array
    {
        return [
            'hero_heading' => fake()->sentence(6),
            'hero_subtitle' => fake()->paragraph(),
            'hero_primary_cta_text' => 'Explore the Portfolio',
            'hero_primary_cta_url' => '#portfolio',
            'hero_secondary_cta_text' => 'Start Learning',
            'hero_secondary_cta_url' => '#learn',
            'hero_image' => null,
            'about_heading' => 'Bringing structure, knowledge and people together.',
            'about_description' => fake()->paragraph(3),
            'about_button_text' => 'Connect and learn more',
            'about_button_url' => '#contact',
            'promo_heading' => 'Have a project or learning goal?',
            'promo_description' => fake()->sentence(),
            'promo_button_text' => 'Get in Touch',
            'promo_button_url' => '#contact',
        ];
    }
}
