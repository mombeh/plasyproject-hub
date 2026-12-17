<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('hero_heading')->default('Turning ideas into structured work');
            $table->text('hero_subtitle')->default('A professional portfolio and learning hub for practical project management, workplace productivity and professional development.');
            $table->string('hero_primary_cta_text')->default('Explore the Portfolio');
            $table->string('hero_primary_cta_url')->default('#portfolio');
            $table->string('hero_secondary_cta_text')->default('Start Learning');
            $table->string('hero_secondary_cta_url')->default('#learn');
            $table->string('hero_image')->nullable();
            $table->text('about_heading')->default('Bringing structure, knowledge and people together.');
            $table->text('about_description')->default('PlasyProject Hub is the professional portfolio and learning platform of Sirri Placidus, a Project Manager and Operations Coordinator based in Yaoundé, Cameroon.');
            $table->string('about_button_text')->default('Connect and learn more');
            $table->string('about_button_url')->default('#contact');
            $table->string('promo_heading')->default('Have a project or learning goal?');
            $table->text('promo_description')->default('Let us discuss how consulting, training or mentorship can support your next step.');
            $table->string('promo_button_text')->default('Get in Touch');
            $table->string('promo_button_url')->default('#contact');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};
