<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->text('what_offers')->nullable();
            $table->text('problems_addressed')->nullable();
            $table->text('target_audience')->nullable();
            $table->text('included')->nullable();
            $table->text('deliverables')->nullable();
            $table->text('requirements')->nullable();
            $table->string('estimated_duration', 100)->nullable();
            $table->json('technologies')->nullable();
            $table->string('starting_price', 100)->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['is_featured', 'status']);
            $table->index(['service_category_id', 'status']);
        });

        Schema::create('service_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('email', 255);
            $table->string('phone', 50)->nullable();
            $table->string('organization', 120)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->string('preferred_contact_method', 50)->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_enquiries');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
    }
};
