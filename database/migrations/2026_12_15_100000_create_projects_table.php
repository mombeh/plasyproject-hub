<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('excerpt')->nullable();
            $table->longText('description')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();
            $table->string('category', 100)->nullable();
            $table->json('technologies')->nullable();
            $table->text('problem')->nullable();
            $table->text('objectives')->nullable();
            $table->text('approach')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('results')->nullable();
            $table->text('lessons_learned')->nullable();
            $table->string('live_url', 2048)->nullable();
            $table->string('github_url', 2048)->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
