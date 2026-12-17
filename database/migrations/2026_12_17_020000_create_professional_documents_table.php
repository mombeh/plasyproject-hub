<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professional_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->string('document_type', 50)->index();
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('file_type', 50);
            $table->unsignedBigInteger('file_size');
            $table->boolean('is_primary_cv')->default(false)->index();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'document_type']);
            $table->index(['is_primary_cv', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professional_documents');
    }
};
