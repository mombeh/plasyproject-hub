<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseModule;
use App\Models\LearningResource;
use App\Models\Lesson;
use Inertia\Inertia;
use Inertia\Response;

class LearningController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Learning/Index', [
            'stats' => [
                'categories' => CourseCategory::query()->count(),
                'courses' => Course::query()->count(),
                'published_courses' => Course::query()->published()->count(),
                'draft_courses' => Course::query()->where('status', 'draft')->count(),
                'modules' => CourseModule::query()->count(),
                'lessons' => Lesson::query()->count(),
                'published_lessons' => Lesson::query()->published()->count(),
                'resources' => LearningResource::query()->count(),
                'published_resources' => LearningResource::query()->where('status', 'published')->count(),
            ],
            'recentCourses' => Course::query()
                ->with('category:id,name')
                ->latest('updated_at')
                ->limit(5)
                ->get(['id', 'title', 'slug', 'course_category_id', 'difficulty', 'status', 'is_featured', 'published_at', 'updated_at']),
        ]);
    }
}
