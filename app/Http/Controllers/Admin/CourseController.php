<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourseRequest;
use App\Http\Requests\Admin\UpdateCourseRequest;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Learning/Courses/Index', [
            'courses' => Course::query()
                ->with('category:id,name')
                ->withCount(['modules', 'lessons'])
                ->latest('updated_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Learning/Courses/Create', [
            'categories' => CourseCategory::query()->orderBy('sort_order')->orderBy('id')->get(['id', 'name']),
        ]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $data['user_id'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title']);
            $data['is_featured'] = $request->boolean('is_featured');

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null;

            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('courses/cover', 'public');
            }

            Course::create($data);
        });

        return redirect()
            ->route('admin.learning.courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): Response
    {
        $course->load([
            'category:id,name,slug',
            'modules.lessons.resources',
        ]);

        return Inertia::render('Admin/Learning/Courses/Show', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course): Response
    {
        return Inertia::render('Admin/Learning/Courses/Edit', [
            'course' => $course,
            'categories' => CourseCategory::query()->orderBy('sort_order')->orderBy('id')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        DB::transaction(function () use ($request, $course) {
            $data = $request->validated();

            $data['slug'] = $this->uniqueSlug(
                $data['slug'] ?? $course->slug,
                $course->id
            );
            $data['is_featured'] = $request->boolean('is_featured');

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? $course->published_at ?? now())
                : null;

            if ($request->hasFile('cover_image')) {
                if ($course->cover_image) {
                    $this->deleteImageIfUnused($course->cover_image, $course->id);
                }

                $data['cover_image'] = $request->file('cover_image')->store('courses/cover', 'public');
            } elseif ($request->boolean('remove_cover_image') && $course->cover_image) {
                $this->deleteImageIfUnused($course->cover_image, $course->id);
                $data['cover_image'] = null;
            }

            unset($data['remove_cover_image']);

            $course->update($data);
        });

        return redirect()
            ->route('admin.learning.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        DB::transaction(function () use ($course) {
            // Resources attached (or detached via nullOnDelete) keep their files;
            // only the course cover is owned solely by the course.
            if ($course->cover_image) {
                $this->deleteImageIfUnused($course->cover_image, $course->id);
            }

            $course->delete();
        });

        return back()->with('success', 'Course deleted successfully.');
    }

    public function preview(Course $course): Response
    {
        $course->load([
            'category:id,name,slug',
            'modules' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            'modules.lessons' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
            'resources' => fn ($query) => $query->orderBy('sort_order')->orderBy('id'),
        ]);

        return Inertia::render('Learn/Course', [
            'course' => $course,
            'modules' => $course->modules,
            'resources' => $course->resources,
            'preview' => true,
        ]);
    }

    public function publish(Course $course): RedirectResponse
    {
        $course->update([
            'status' => 'published',
            'published_at' => $course->published_at ?? now(),
        ]);

        return back()->with('success', 'Course published successfully.');
    }

    public function unpublish(Course $course): RedirectResponse
    {
        $course->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Course unpublished successfully.');
    }

    public function toggleFeatured(Course $course): RedirectResponse
    {
        $course->update([
            'is_featured' => ! $course->is_featured,
        ]);

        return back()->with(
            'success',
            $course->is_featured ? 'Course marked as featured.' : 'Course unmarked as featured.'
        );
    }

    private function deleteImageIfUnused(string $path, ?int $exceptCourseId = null): void
    {
        $inUse = Course::query()
            ->when($exceptCourseId, fn ($query) => $query->whereKeyNot($exceptCourseId))
            ->where('cover_image', $path)
            ->exists();

        if (! $inUse && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'course';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Course::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
