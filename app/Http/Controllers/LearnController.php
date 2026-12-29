<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\LearningResource;
use App\Models\Lesson;
use Inertia\Inertia;
use Inertia\Response;

class LearnController extends Controller
{
    public function index(): Response
    {
        $categories = CourseCategory::query()
            ->withCount(['courses' => fn ($query) => $query->published(), 'resources' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredCourses = Course::query()
            ->published()
            ->where('is_featured', true)
            ->with('category:id,name,slug')
            ->orderBy('sort_order')
            ->latest('published_at')
            ->limit(3)
            ->get([
                'id', 'title', 'slug', 'excerpt', 'course_category_id', 'difficulty',
                'estimated_duration', 'cover_image', 'technologies', 'published_at',
            ]);

        $courses = Course::query()
            ->published()
            ->with('category:id,name,slug')
            ->withCount(['modules' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('sort_order')
            ->latest('published_at')
            ->get([
                'id', 'title', 'slug', 'excerpt', 'course_category_id', 'difficulty',
                'estimated_duration', 'cover_image', 'technologies', 'is_featured', 'published_at',
            ]);

        $resources = LearningResource::query()
            ->where('status', 'published')
            ->with(['category:id,name'])
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->limit(12)
            ->get([
                'id', 'title', 'description', 'file_path', 'external_url', 'original_filename',
                'file_type', 'file_size', 'course_category_id', 'course_id', 'lesson_id',
            ]);

        return Inertia::render('Learn', [
            'categories' => $categories,
            'featuredCourses' => $featuredCourses,
            'courses' => $courses,
            'resources' => $resources,
        ]);
    }

    public function course(Course $course): Response
    {
        abort_unless($this->isPubliclyAvailable($course), 404);

        $modules = $course->modules()
            ->where('status', 'published')
            ->with(['lessons' => fn ($query) => $query->published()->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $resources = LearningResource::query()
            ->where('status', 'published')
            ->where('course_id', $course->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Learn/Course', [
            'course' => $course->load('category:id,name,slug'),
            'modules' => $modules,
            'resources' => $resources,
        ]);
    }

    public function lesson(Course $course, Lesson $lesson): Response
    {
        abort_unless(
            $this->isPubliclyAvailable($course)
            && $lesson->course_id === $course->id
            && $lesson->status === 'published'
            && $lesson->published_at !== null
            && $lesson->published_at->lte(now())
            && $lesson->module?->status === 'published',
            404
        );

        $orderedLessons = Lesson::query()
            ->where('lessons.status', 'published')
            ->whereNotNull('lessons.published_at')
            ->where('lessons.published_at', '<=', now())
            ->where('lessons.course_id', $course->id)
            ->join('course_modules', 'course_modules.id', '=', 'lessons.course_module_id')
            ->where('course_modules.status', 'published')
            ->orderBy('course_modules.sort_order')
            ->orderBy('course_modules.id')
            ->orderBy('lessons.sort_order')
            ->orderBy('lessons.id')
            ->get(['lessons.id', 'lessons.title', 'lessons.slug']);

        $index = null;

        foreach ($orderedLessons as $position => $orderedLesson) {
            if ($orderedLesson->id === $lesson->id) {
                $index = $position;
                break;
            }
        }

        $previousLesson = $index !== null && $index > 0
            ? $orderedLessons[$index - 1]
            : null;
        $nextLesson = $index !== null && $index < count($orderedLessons) - 1
            ? $orderedLessons[$index + 1]
            : null;

        $resources = LearningResource::query()
            ->where('status', 'published')
            ->where('lesson_id', $lesson->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $courseResources = LearningResource::query()
            ->where('status', 'published')
            ->where('course_id', $course->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Learn/Lesson', [
            'course' => $course->load('category:id,name,slug'),
            'module' => $lesson->module,
            'lesson' => $lesson,
            'resources' => $resources,
            'courseResources' => $courseResources,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
        ]);
    }

    private function isPubliclyAvailable(Course $course): bool
    {
        return $course->status === 'published'
            && $course->published_at !== null
            && $course->published_at->lte(now());
    }

    public function resources(): Response
    {
        $categories = \App\Models\ResourceCategory::query()
            ->visible()
            ->get(['id', 'name', 'slug', 'description']);

        $resources = LearningResource::query()
            ->published()
            ->general()
            ->with(['resourceCategory:id,name,slug', 'course:id,title,slug'])
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Resources/Index', [
            'categories' => $categories,
            'resources' => $resources,
        ]);
    }
}
