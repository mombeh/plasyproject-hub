<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The original create_articles_table migration only created id + timestamps,
 * so every blog query (including the home page) failed. This adds the columns
 * the Article model, form requests and controllers use. It is a separate
 * migration so databases that already ran the empty one are fixed too.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('articles', 'title')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            // Keep articles if their author account is deleted.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('excerpt')->nullable();
            $table->string('cover_image', 2048)->nullable();
            $table->json('content');
            $table->string('category', 100)->nullable();
            $table->json('tags')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'title', 'excerpt', 'cover_image', 'content',
                'category', 'tags', 'status', 'published_at', 'slug',
            ]);
        });
    }
};
