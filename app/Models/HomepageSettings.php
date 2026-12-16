<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'hero_heading',
    'hero_subtitle',
    'hero_primary_cta_text',
    'hero_primary_cta_url',
    'hero_secondary_cta_text',
    'hero_secondary_cta_url',
    'hero_image',
    'about_heading',
    'about_description',
    'about_button_text',
    'about_button_url',
    'promo_heading',
    'promo_description',
    'promo_button_text',
    'promo_button_url',
])]
class HomepageSettings extends Model
{
    /**
     * Get the singleton homepage settings instance, creating defaults if none exist.
     */
    public static function get(): self
    {
        return static::query()->first() ?? static::create([
            'hero_heading' => 'Turning ideas into structured work',
            'hero_subtitle' => 'A professional portfolio and learning hub for practical project management, workplace productivity and professional development.',
            'hero_primary_cta_text' => 'Explore the Portfolio',
            'hero_primary_cta_url' => '#portfolio',
            'hero_secondary_cta_text' => 'Start Learning',
            'hero_secondary_cta_url' => '#learn',
            'hero_image' => null,
            'about_heading' => 'Bringing structure, knowledge and people together.',
            'about_description' => 'PlasyProject Hub is the professional portfolio and learning platform of Sirri Placidus, a Project Manager and Operations Coordinator based in Yaoundé, Cameroon.',
            'about_button_text' => 'Connect and learn more',
            'about_button_url' => '#contact',
            'promo_heading' => 'Have a project or learning goal?',
            'promo_description' => "Let's discuss how consulting, training or mentorship can support your next step.",
            'promo_button_text' => 'Get in Touch',
            'promo_button_url' => '#contact',
        ]);
    }

    /**
     * Prevent creating more than one settings record.
     */
    protected static function booted(): void
    {
        static::creating(function ($model): bool {
            if (static::query()->exists()) {
                return false;
            }

            return true;
        });
    }

    /**
     * Prevent deletion of the singleton settings record.
     */
    public function delete(): bool
    {
        return false;
    }
}
