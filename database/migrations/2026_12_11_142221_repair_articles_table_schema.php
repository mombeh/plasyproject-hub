<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'user_id' => fn (Blueprint $table) => $table->foreignId('user_id')->nullable(),
            'title' => fn (Blueprint $table) => $table->string('title', 180)->nullable(),
            'slug' => fn (Blueprint $table) => $table->string('slug', 200)->nullable(),
            'excerpt' => fn (Blueprint $table) => $table->text('excerpt')->nullable(),
            'cover_image' => fn (Blueprint $table) => $table->string('cover_image')->nullable(),
            'content' => fn (Blueprint $table) => $table->json('content')->nullable(),
            'category' => fn (Blueprint $table) => $table->string('category', 100)->nullable(),
            'tags' => fn (Blueprint $table) => $table->json('tags')->nullable(),
            'status' => fn (Blueprint $table) => $table->string('status', 20)->default('draft'),
            'published_at' => fn (Blueprint $table) => $table->timestamp('published_at')->nullable(),
        ];

        foreach ($columns as $column => $definition) {
            if (! Schema::hasColumn('articles', $column)) {
                Schema::table('articles', function (Blueprint $table) use ($definition) {
                    $definition($table);
                });
            }
        }
    }

    public function down(): void
    {
        // Intentionally leave repaired columns in place to avoid deleting data.
    }
};
