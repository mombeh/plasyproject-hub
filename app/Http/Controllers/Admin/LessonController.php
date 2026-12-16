<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLessonRequest;
use App\Http\Requests\Admin\UpdateLessonRequest;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    public function create(Course $course, CourseModule $module): Response
    {
        abort_unless($module->course_id === $course->id, 404);

        return Inertia::render('Admin/Learning/Lessons/Create', [
            'course' => $course,
            'module' => $module,
        ]);
    }

    public function store(StoreLessonRequest $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $data = $request->validated();

        $data['course_id'] = $course->id;
        $data['course_module_id'] = $module->id;
        $data['slug'] = $this->uniqueSlug($module->id, $data['slug'] ?? $data['title']);
        $data['sort_order'] = $data['sort_order'] ?? $module->lessons()->count();

        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? now())
            : null;

        $module->lessons()->create($data);

        return redirect()
            ->route('admin.learning.courses.show', $course)
            ->with('success', 'Lesson created successfully.');
    }

    public function edit(Course $course, CourseModule $module, Lesson $lesson): Response
    {
        $this->ensureBelongs($course, $module, $lesson);

        return Inertia::render('Admin/Learning/Lessons/Edit', [
            'course' => $course,
            'module' => $module,
            'lesson' => $lesson,
        ]);
    }

    public function update(UpdateLessonRequest $request, Course $course, CourseModule $module, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongs($course, $module, $lesson);

        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug(
            $module->id,
            $data['slug'] ?? $lesson->slug,
            $lesson->id
        );

        $data['published_at'] = $data['status'] === 'published'
            ? ($data['published_at'] ?? $lesson->published_at ?? now())
            : null;

        $lesson->update($data);

        return redirect()
            ->route('admin.learning.courses.show', $course)
            ->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Course $course, CourseModule $module, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongs($course, $module, $lesson);

        $lesson->delete();

        return back()->with('success', 'Lesson deleted successfully.');
    }

    public function preview(Course $course, CourseModule $module, Lesson $lesson): Response
    {
        $this->ensureBelongs($course, $module, $lesson);

        $lesson->load(['module', 'resources']);

        return Inertia::render('Learn/Lesson', [
            'course' => $course->load('category:id,name,slug'),
            'module' => $module,
            'lesson' => $lesson,
            'resources' => $lesson->resources,
            'courseResources' => [],
            'previousLesson' => null,
            'nextLesson' => null,
            'preview' => true,
        ]);
    }

    public function reorder(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $validated = $request->validate([
            'lesson_ids' => ['required', 'array'],
            'lesson_ids.*' => ['integer', 'exists:lessons,id'],
        ]);

        foreach ($validated['lesson_ids'] as $index => $lessonId) {
            $module->lessons()->whereKey($lessonId)->update(['sort_order' => $index]);
        }

        return back()->with('success', 'Lessons reordered successfully.');
    }

    public function publish(Course $course, CourseModule $module, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongs($course, $module, $lesson);

        $lesson->update([
            'status' => 'published',
            'published_at' => $lesson->published_at ?? now(),
        ]);

        return back()->with('success', 'Lesson published successfully.');
    }

    public function unpublish(Course $course, CourseModule $module, Lesson $lesson): RedirectResponse
    {
        $this->ensureBelongs($course, $module, $lesson);

        $lesson->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Lesson unpublished successfully.');
    }

    private function ensureBelongs(Course $course, CourseModule $module, Lesson $lesson): void
    {
        abort_unless(
            $module->course_id === $course->id
            && $lesson->course_module_id === $module->id
            && $lesson->course_id === $course->id,
            404
        );
    }

    private function uniqueSlug(int $moduleId, string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'lesson';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Lesson::query()
                ->where('course_module_id', $moduleId)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
