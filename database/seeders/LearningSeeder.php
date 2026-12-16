<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LearningSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('is_admin', true)->value('id');

        $areas = [
            [
                'name' => 'Project Management Fundamentals',
                'description' => 'Understand what projects are, the project life cycle, the project manager’s role, and how to manage stakeholders.',
                'topics' => ['Project initiation', 'Needs analysis', 'Scope definition', 'Stakeholder management'],
            ],
            [
                'name' => 'Planning, Scheduling & Monitoring',
                'description' => 'Learn how to turn project objectives into structured activities, timelines, budgets, and manageable work.',
                'topics' => ['Work Breakdown Structure', 'Scheduling', 'Resource allocation', 'Budgeting and risk management'],
            ],
            [
                'name' => 'Computer Fundamentals & Networking',
                'description' => 'Build a foundation in computer use, digital concepts, and the basics of how computer networks connect.',
                'topics' => ['Computer fundamentals', 'Hardware and software', 'PAN, LAN, MAN and WAN', 'Internet basics'],
            ],
            [
                'name' => 'Webmaster Basics',
                'description' => 'Explore the fundamentals of websites, website management, and the responsibilities involved in maintaining a web presence.',
                'topics' => ['How websites work', 'Domains and hosting', 'Website management', 'Basic web concepts'],
            ],
            [
                'name' => 'Google Workspace',
                'description' => 'Use everyday digital tools to organize information, collaborate, communicate, and manage documents.',
                'topics' => ['Google Docs', 'Google Sheets', 'Google Drive', 'Google Calendar'],
            ],
            [
                'name' => 'Trello & Canva',
                'description' => 'Discover practical tools for organizing tasks, tracking work, and creating clear visual communication materials.',
                'topics' => ['Trello boards and cards', 'Task organization', 'Canva fundamentals', 'Visual communication'],
            ],
        ];

        foreach ($areas as $index => $area) {
            $category = CourseCategory::query()->updateOrCreate(
                ['slug' => Str::slug($area['name'])],
                [
                    'name' => $area['name'],
                    'description' => $area['description'],
                    'topics' => $area['topics'],
                    'sort_order' => $index,
                ],
            );

            $topicsList = implode("\n", array_map(fn (string $topic) => '- '.$topic, $area['topics']));

            Course::query()->updateOrCreate(
                ['slug' => Str::slug($area['name'])],
                [
                    'user_id' => $authorId,
                    'course_category_id' => $category->id,
                    'title' => $area['name'],
                    'excerpt' => $area['description'],
                    'description' => $area['description']."\n\nTopics covered:\n".$topicsList,
                    'difficulty' => 'beginner',
                    'sort_order' => $index,
                    'status' => 'draft',
                    'is_featured' => false,
                    'published_at' => null,
                ],
            );
        }
    }
}
