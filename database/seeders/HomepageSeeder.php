<?php

namespace Database\Seeders;

use App\Models\HomepageSettings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        HomepageSettings::query()->firstOrCreate(
            [],
            [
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
                'promo_description' => 'Let us discuss how consulting, training or mentorship can support your next step.',
                'promo_button_text' => 'Get in Touch',
                'promo_button_url' => '#contact',
            ]
        );
    }
}
