<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('heading');
            $table->text('description')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $sections = [
            ['section_key' => 'hero', 'heading' => 'Hero Section', 'description' => 'Main hero banner at the top of the homepage.', 'is_visible' => true, 'sort_order' => 1],
            ['section_key' => 'about', 'heading' => 'About Preview', 'description' => 'Short about section below the hero.', 'is_visible' => true, 'sort_order' => 2],
            ['section_key' => 'projects', 'heading' => 'Selected Experience', 'description' => 'Featured portfolio projects.', 'is_visible' => true, 'sort_order' => 3],
            ['section_key' => 'learning', 'heading' => 'Open Learning Hub', 'description' => 'Featured learning courses.', 'is_visible' => true, 'sort_order' => 4],
            ['section_key' => 'services', 'heading' => 'Work Together', 'description' => 'Featured services offered.', 'is_visible' => true, 'sort_order' => 5],
            ['section_key' => 'articles', 'heading' => 'Latest Articles', 'description' => 'Recent blog articles.', 'is_visible' => true, 'sort_order' => 6],
            ['section_key' => 'promo', 'heading' => 'Have a project or learning goal?', 'description' => 'Promotional call-to-action section.', 'is_visible' => true, 'sort_order' => 7],
        ];

        foreach ($sections as $section) {
            \Illuminate\Support\Facades\DB::table('homepage_sections')->insert([
                'section_key' => $section['section_key'],
                'heading' => $section['heading'],
                'description' => $section['description'],
                'is_visible' => $section['is_visible'],
                'sort_order' => $section['sort_order'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
    }
};
