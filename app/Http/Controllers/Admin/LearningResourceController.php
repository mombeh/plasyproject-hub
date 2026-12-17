<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLearningResourceRequest;
use App\Http\Requests\Admin\UpdateLearningResourceRequest;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\LearningResource;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class LearningResourceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Learning/Resources/Index', [
            'resources' => LearningResource::query()
                ->with(['category:id,name', 'course:id,title', 'lesson:id,title'])
                ->latest('updated_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Learning/Resources/Create', [
            ...$this->formProps(),
        ]);
    }

    public function store(StoreLearningResourceRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $data['user_id'] = $request->user()->id;

            unset($data['file']);

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $data['file_path'] = $file->store('learning-resources', 'public');
                $data['original_filename'] = $file->getClientOriginalName();
                $data['file_type'] = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'file');
                $data['file_size'] = $file->getSize();
                $data['external_url'] = null;
            }

            LearningResource::create($data);
        });

        return redirect()
            ->route('admin.learning.resources.index')
            ->with('success', 'Learning resource created successfully.');
    }

    public function edit(LearningResource $learningResource): Response
    {
        return Inertia::render('Admin/Learning/Resources/Edit', [
            'resource' => $learningResource,
            ...$this->formProps(),
        ]);
    }

    public function update(UpdateLearningResourceRequest $request, LearningResource $learningResource): RedirectResponse
    {
        DB::transaction(function () use ($request, $learningResource) {
            $data = $request->validated();

            unset($data['file']);

            if ($request->hasFile('file')) {
                if ($learningResource->file_path) {
                    $this->deleteFileIfUnused($learningResource->file_path, $learningResource->id);
                }

                $file = $request->file('file');

                $data['file_path'] = $file->store('learning-resources', 'public');
                $data['original_filename'] = $file->getClientOriginalName();
                $data['file_type'] = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'file');
                $data['file_size'] = $file->getSize();
                $data['external_url'] = null;
            } elseif (! empty($data['external_url'])) {
                if ($learningResource->file_path) {
                    $this->deleteFileIfUnused($learningResource->file_path, $learningResource->id);
                }

                $data['file_path'] = null;
                $data['original_filename'] = null;
                $data['file_type'] = null;
                $data['file_size'] = null;
            } else {
                // Keep the existing file/external link untouched.
                unset($data['external_url']);
            }

            $learningResource->update($data);
        });

        return redirect()
            ->route('admin.learning.resources.index')
            ->with('success', 'Learning resource updated successfully.');
    }

    public function destroy(LearningResource $learningResource): RedirectResponse
    {
        DB::transaction(function () use ($learningResource) {
            if ($learningResource->file_path) {
                $this->deleteFileIfUnused($learningResource->file_path, $learningResource->id);
            }

            $learningResource->delete();
        });

        return back()->with('success', 'Learning resource deleted successfully.');
    }

    public function publish(LearningResource $learningResource): RedirectResponse
    {
        $learningResource->update(['status' => 'published']);

        return back()->with('success', 'Resource published successfully.');
    }

    public function unpublish(LearningResource $learningResource): RedirectResponse
    {
        $learningResource->update(['status' => 'draft']);

        return back()->with('success', 'Resource unpublished successfully.');
    }

    private function formProps(): array
    {
        return [
            'categories' => CourseCategory::query()->orderBy('sort_order')->orderBy('id')->get(['id', 'name']),
            'resourceCategories' => \App\Models\ResourceCategory::query()->visible()->get(['id', 'name']),
            'courses' => Course::query()->orderBy('title')->get(['id', 'title']),
            'lessons' => Lesson::query()->orderBy('title')->get(['id', 'title', 'course_id']),
            'resourceTypes' => [
                'learning' => 'Learning Resource (Course/Lesson)',
                'general' => 'General Resource (Standalone)',
            ],
        ];
    }

    private function deleteFileIfUnused(string $path, ?int $exceptResourceId = null): void
    {
        $inUse = LearningResource::query()
            ->when($exceptResourceId, fn ($query) => $query->whereKeyNot($exceptResourceId))
            ->where('file_path', $path)
            ->exists();

        if (! $inUse && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
