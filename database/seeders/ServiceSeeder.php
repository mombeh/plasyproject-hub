<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $individualCategory = ServiceCategory::create([
            'name' => 'Individual Services',
            'slug' => 'individual-services',
            'description' => 'Practical support for students, graduates, and individuals preparing for professional opportunities.',
            'sort_order' => 0,
            'is_visible' => true,
        ]);

        $organizationalCategory = ServiceCategory::create([
            'name' => 'Organizational Services',
            'slug' => 'organizational-services',
            'description' => 'Practical organizational support for vocational centers, schools, and small and medium-sized enterprises.',
            'sort_order' => 1,
            'is_visible' => true,
        ]);

        // Individual Services
        Service::create([
            'user_id' => null,
            'service_category_id' => $individualCategory->id,
            'title' => 'CV & Cover Letter Coaching',
            'slug' => 'cv-cover-letter-coaching',
            'short_description' => 'Get practical guidance on presenting your qualifications, experience, and skills clearly when applying for opportunities.',
            'description' => 'One-on-one coaching to help you craft a compelling CV and cover letter that highlights your qualifications, experience, and skills when applying for professional opportunities.',
            'sort_order' => 0,
            'what_offers' => 'CV improvement guidance, cover letter preparation, and professional presentation coaching.',
            'problems_addressed' => 'Difficulty presenting qualifications and experience clearly in job applications.',
            'target_audience' => 'Students, graduates, and individuals preparing for professional opportunities.',
            'included' => 'CV review, cover letter drafting, and presentation guidance.',
            'deliverables' => 'A polished CV and tailored cover letter ready for job applications.',
            'requirements' => 'Current CV or resume, job descriptions of interest, and career goals.',
            'estimated_duration' => '2 hours',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        Service::create([
            'user_id' => null,
            'service_category_id' => $individualCategory->id,
            'title' => 'Project Management Tool Training',
            'slug' => 'project-management-tool-training',
            'short_description' => 'Develop practical skills in using tools that help organize tasks, track progress, and manage everyday project activities.',
            'description' => 'Guided training sessions to help you develop practical skills in using tools that help organize tasks, track progress, and manage everyday project activities.',
            'sort_order' => 1,
            'what_offers' => 'Task organization, project tracking, and digital productivity tools training.',
            'problems_addressed' => 'Disorganized task management and difficulty tracking project progress.',
            'target_audience' => 'Individuals and teams seeking to improve project organization and productivity.',
            'included' => 'Hands-on training with task management and project tracking tools.',
            'deliverables' => 'Practical skills in using project management tools for daily work.',
            'requirements' => 'Access to a computer and internet connection.',
            'estimated_duration' => '4 hours',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        Service::create([
            'user_id' => null,
            'service_category_id' => $individualCategory->id,
            'title' => 'Internship Readiness Mentorship',
            'slug' => 'internship-readiness-mentorship',
            'short_description' => 'Prepare for professional environments by developing workplace awareness, organization, and practical working habits.',
            'description' => 'Mentorship to help you prepare for professional environments by developing workplace awareness, organization, and practical working habits.',
            'sort_order' => 2,
            'what_offers' => 'Workplace readiness, professional communication, and task management mentorship.',
            'problems_addressed' => 'Limited workplace awareness and professional communication skills.',
            'target_audience' => 'Students and graduates preparing for internships and first professional roles.',
            'included' => 'Workplace readiness coaching, communication skills development, and task management guidance.',
            'deliverables' => 'Confidence and practical skills for internship and professional environments.',
            'requirements' => 'Career goals and areas of interest.',
            'estimated_duration' => '3 hours',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        // Organizational Services
        Service::create([
            'user_id' => null,
            'service_category_id' => $organizationalCategory->id,
            'title' => 'SOP Design & Documentation',
            'slug' => 'sop-design-documentation',
            'short_description' => 'Structure organizational procedures into clear documentation that supports consistent operations.',
            'description' => 'Support with designing and documenting Standard Operating Procedures and process documentation that supports consistent organizational operations.',
            'sort_order' => 0,
            'what_offers' => 'Standard Operating Procedures, process documentation, and operational guidelines.',
            'problems_addressed' => 'Inconsistent operations and lack of documented procedures.',
            'target_audience' => 'Vocational centers, schools, and SMEs needing structured operational documentation.',
            'included' => 'SOP design, process documentation, and operational guidelines.',
            'deliverables' => 'Documented SOPs and operational guidelines for consistent operations.',
            'requirements' => 'Access to current processes and procedures documentation.',
            'estimated_duration' => '1 week',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => true,
            'published_at' => now(),
        ]);

        Service::create([
            'user_id' => null,
            'service_category_id' => $organizationalCategory->id,
            'title' => 'Master Task Trackers',
            'slug' => 'master-task-trackers',
            'short_description' => 'Set up structured task-tracking systems that help teams organize responsibilities and monitor ongoing work.',
            'description' => 'Set up structured task-tracking systems that help teams organize responsibilities and monitor ongoing work.',
            'sort_order' => 1,
            'what_offers' => 'Task tracking templates, responsibility organization, and progress monitoring.',
            'problems_addressed' => 'Disorganized team responsibilities and difficulty monitoring work progress.',
            'target_audience' => 'Teams and organizations needing structured task tracking.',
            'included' => 'Task tracking setup, responsibility templates, and progress monitoring systems.',
            'deliverables' => 'A working task-tracking system for team responsibilities.',
            'requirements' => 'Team structure and responsibility overview.',
            'estimated_duration' => '3 days',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        Service::create([
            'user_id' => null,
            'service_category_id' => $organizationalCategory->id,
            'title' => 'Training Center Coordination',
            'slug' => 'training-center-coordination',
            'short_description' => 'Support the organization of training activities, administrative workflows, and day-to-day coordination.',
            'description' => 'Support for organizing training activities, administrative workflows, and day-to-day coordination at training centers.',
            'sort_order' => 2,
            'what_offers' => 'Activity coordination, administrative workflows, and attendance organization.',
            'problems_addressed' => 'Disorganized training activities and administrative workflows.',
            'target_audience' => 'Vocational training centers and educational organizations.',
            'included' => 'Training activity coordination and administrative workflow setup.',
            'deliverables' => 'Organized training schedules and administrative processes.',
            'requirements' => 'Training calendar and staff information.',
            'estimated_duration' => '2 weeks',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        Service::create([
            'user_id' => null,
            'service_category_id' => $organizationalCategory->id,
            'title' => 'Digital Workflow Setup',
            'slug' => 'digital-workflow-setup',
            'short_description' => 'Help vocational centers, schools, and SMEs organize basic digital processes using practical tools.',
            'description' => 'Help vocational centers, schools, and SMEs organize basic digital processes using practical tools like Google Workspace.',
            'sort_order' => 3,
            'what_offers' => 'Digital record organization, Google Workspace setup, and workflow improvement.',
            'problems_addressed' => 'Paper-based or disorganized digital processes.',
            'target_audience' => 'Vocational centers, schools, and SMEs digitizing their operations.',
            'included' => 'Digital record setup, Google Workspace configuration, and workflow improvement.',
            'deliverables' => 'Organized digital processes and workflow documentation.',
            'requirements' => 'Current process documentation and admin access to tools.',
            'estimated_duration' => '1 week',
            'technologies' => null,
            'starting_price' => null,
            'external_url' => null,
            'status' => 'published',
            'is_featured' => false,
            'published_at' => now(),
        ]);
    }
}
