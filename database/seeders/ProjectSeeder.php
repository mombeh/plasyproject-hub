<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('is_admin', true)->value('id');

        $projects = [
            [
                'title' => 'Weekly Master Task Tracker & Executive Dashboard System',
                'excerpt' => 'A structured task-tracking and reporting workflow designed to coordinate staff and interns.',
                'category' => 'Planning & Performance Tracking',
                'technologies' => ['Task Tracking', 'Coordination', 'Reporting'],
                'problem' => 'Coordinating the work of more than 10 staff members and interns requires a clear way to organize tasks and monitor progress.',
                'approach' => 'Developed a weekly master task-tracking and executive dashboard approach to make responsibilities and ongoing work easier to follow.',
                'results' => 'A centralized view of assigned tasks and progress, supporting clearer coordination and visibility.',
            ],
            [
                'title' => 'SOPs, Center Handbook & Attendance Control Workflows',
                'excerpt' => 'Organized operational documentation and attendance-control workflows for a training center.',
                'category' => 'Operations & Process Management',
                'technologies' => ['SOPs', 'Documentation', 'Attendance'],
                'problem' => 'Training-center operations need consistent procedures, clear guidance, and organized attendance processes.',
                'approach' => 'Worked on Standard Operating Procedures, a center handbook, and attendance-control workflows.',
                'results' => 'Documented procedures and structured workflows to support more consistent day-to-day operations.',
            ],
            [
                'title' => 'Open Door Day & Hybrid Knowledge-Sharing Event',
                'excerpt' => 'Planning and coordination of an event combining in-person and online participation.',
                'category' => 'Event Planning & Coordination',
                'technologies' => ['Event Planning', 'Coordination', 'Communication'],
                'problem' => 'An Open Door Day and knowledge-sharing event requires planning and coordination across activities and participants.',
                'approach' => 'Contributed to the planning and coordination of an Open Door Day and a hybrid knowledge-sharing event.',
                'results' => 'Event planning and coordination activities organized around the knowledge-sharing objectives.',
            ],
            [
                'title' => 'Telecom Operations, Secretariat & Client Follow-Up',
                'excerpt' => 'Administrative coordination, sales support and client follow-up in a telecom environment.',
                'category' => 'Telecom Operations',
                'technologies' => ['Operations', 'Secretariat', 'Client Follow-Up'],
                'problem' => 'The work involved project management, secretariat, and sales responsibilities in a telecom business environment.',
                'approach' => 'Handled responsibilities across project management, secretariat activities, sales, and client follow-up at Stanlo Telecom.',
                'results' => 'Supported the organization of operational and client-facing responsibilities.',
            ],
        ];

        foreach ($projects as $index => $project) {
            Project::query()->updateOrCreate(
                ['slug' => Str::slug($project['title'])],
                [
                    ...$project,
                    'user_id' => $authorId,
                    'status' => 'published',
                    'is_featured' => true,
                    'published_at' => now()->subDays($index * 30),
                ],
            );
        }
    }
}
