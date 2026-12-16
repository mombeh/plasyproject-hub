<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModuleRequest;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourseModuleController extends Controller
{
    public function store(ModuleRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        $data['course_id'] = $course->id;
        $data['sort_order'] = $data['sort_order'] ?? $course->modules()->count();

        $course->modules()->create($data);

        return back()->with('success', 'Module created successfully.');
    }

    public function update(ModuleRequest $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $module->update($request->validated());

        return back()->with('success', 'Module updated successfully.');
    }

    public function destroy(Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $module->delete();

        return back()->with('success', 'Module deleted successfully.');
    }

    public function reorder(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'module_ids' => ['required', 'array'],
            'module_ids.*' => ['integer', 'exists:course_modules,id'],
        ]);

        foreach ($validated['module_ids'] as $index => $moduleId) {
            $course->modules()->whereKey($moduleId)->update(['sort_order' => $index]);
        }

        return back()->with('success', 'Modules reordered successfully.');
    }

    public function publish(Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $module->update(['status' => 'published']);

        return back()->with('success', 'Module published successfully.');
    }

    public function unpublish(Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        $module->update(['status' => 'draft']);

        return back()->with('success', 'Module unpublished successfully.');
    }
}
