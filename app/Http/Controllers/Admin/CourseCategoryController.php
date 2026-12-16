<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourseCategoryRequest;
use App\Http\Requests\Admin\UpdateCourseCategoryRequest;
use App\Models\CourseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CourseCategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Learning/Categories/Index', [
            'categories' => CourseCategory::query()
                ->withCount('courses')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(StoreCourseCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['name']);

        CourseCategory::create($data);

        return back()->with('success', 'Category created successfully.');
    }

    public function update(UpdateCourseCategoryRequest $request, CourseCategory $category): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $this->uniqueSlug(
            $data['slug'] ?? $category->slug,
            $category->id
        );

        $category->update($data);

        return back()->with('success', 'Category updated successfully.');
    }

    public function destroy(CourseCategory $category): RedirectResponse
    {
        if ($category->courses()->exists()) {
            return back()->withErrors([
                'category' => 'This category cannot be deleted because courses are assigned to it.',
            ]);
        }

        $category->delete();

        return back()->with('success', 'Category deleted successfully.');
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'category';
        }

        $slug = $base;
        $suffix = 2;

        while (
            CourseCategory::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
