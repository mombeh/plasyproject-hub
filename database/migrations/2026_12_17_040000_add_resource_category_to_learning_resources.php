<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_resources', function (Blueprint $table): void {
            $table->foreignId('resource_category_id')->nullable()->after('course_category_id')
                ->constrained('resource_categories')->nullOnDelete();
            $table->string('resource_type', 30)->default('learning')->after('resource_category_id');
            $table->index(['resource_category_id', 'status']);
            $table->index(['resource_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('learning_resources', function (Blueprint $table): void {
            $table->dropForeign(['resource_category_id']);
            $table->dropColumn(['resource_category_id', 'resource_type']);
        });
    }
};
