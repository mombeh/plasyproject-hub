<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        // Seed default categories
        $categories = [
            ['name' => 'Professional Documents', 'slug' => 'professional-documents', 'description' => 'CV, portfolio, case studies, project documentation', 'sort_order' => 1, 'is_visible' => true],
            ['name' => 'Project Management', 'slug' => 'project-management', 'description' => 'Templates, guides, and tools for project management', 'sort_order' => 2, 'is_visible' => true],
            ['name' => 'Planning and Scheduling', 'slug' => 'planning-scheduling', 'description' => 'Planning templates, schedules, Gantt charts', 'sort_order' => 3, 'is_visible' => true],
            ['name' => 'Productivity', 'slug' => 'productivity', 'description' => 'Productivity tools, trackers, and workflow guides', 'sort_order' => 4, 'is_visible' => true],
            ['name' => 'Templates', 'slug' => 'templates', 'description' => 'Reusable document and spreadsheet templates', 'sort_order' => 5, 'is_visible' => true],
            ['name' => 'Practical Exercises', 'slug' => 'practical-exercises', 'description' => 'Hands-on exercises and worksheets for learning', 'sort_order' => 6, 'is_visible' => true],
            ['name' => 'Learning Materials', 'slug' => 'learning-materials', 'description' => 'Educational resources, guides, and reference materials', 'sort_order' => 7, 'is_visible' => true],
            ['name' => 'Other Resources', 'slug' => 'other-resources', 'description' => 'Miscellaneous downloadable resources', 'sort_order' => 8, 'is_visible' => true],
        ];

        foreach ($categories as $category) {
            \Illuminate\Support\Facades\DB::table('resource_categories')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'description' => $category['description'],
                'sort_order' => $category['sort_order'],
                'is_visible' => $category['is_visible'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_categories');
    }
};
