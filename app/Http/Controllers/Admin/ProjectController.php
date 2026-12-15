<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Projects/Index', [
            'projects' => Project::query()
                ->with('author:id,name')
                ->latest('updated_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Projects/Create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $data['user_id'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug(
                $data['slug'] ?? $data['title']
            );
            $data['is_featured'] = $request->boolean('is_featured');

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null;

            if ($request->hasFile('featured_image')) {
                $data['featured_image'] = $request->file('featured_image')->store('projects/featured', 'public');
            }

            unset($data['images']);

            $project = Project::create($data);

            if ($request->hasFile('images')) {
                $paths = [];

                foreach ($request->file('images') as $image) {
                    $paths[] = $image->store('projects/gallery', 'public');
                }

                $project->forceFill(['gallery' => $paths])->save();
            }
        });

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): Response
    {
        return Inertia::render('Admin/Projects/Edit', [
            'project' => $project,
        ]);
    }

    public function update(
        UpdateProjectRequest $request,
        Project $project
    ): RedirectResponse {
        DB::transaction(function () use ($request, $project) {
            $data = $request->validated();

            $data['slug'] = $this->uniqueSlug(
                $data['slug'] ?? $project->slug,
                $project->id
            );
            $data['is_featured'] = $request->boolean('is_featured');

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? $project->published_at ?? now())
                : null;

            if ($request->hasFile('featured_image')) {
                if ($project->featured_image) {
                    $this->deleteImageIfUnused($project->featured_image, $project->id);
                }

                $data['featured_image'] = $request->file('featured_image')->store('projects/featured', 'public');
            } elseif ($request->boolean('remove_featured_image') && $project->featured_image) {
                $this->deleteImageIfUnused($project->featured_image, $project->id);
                $data['featured_image'] = null;
            }

            $submittedRemovedImages = $data['removed_images'] ?? [];
            $existingGallery = is_array($project->gallery) ? $project->gallery : [];
            $removedImages = array_values(array_intersect(
                is_array($submittedRemovedImages) ? $submittedRemovedImages : [],
                $existingGallery
            ));

            $galleryChanged = $removedImages !== [] || $request->hasFile('images');

            if ($galleryChanged) {
                foreach ($removedImages as $path) {
                    $this->deleteImageIfUnused($path, $project->id);
                }

                $gallery = array_values(array_diff($existingGallery, $removedImages));

                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $gallery[] = $image->store('projects/gallery', 'public');
                    }
                }

                $data['gallery'] = $gallery === [] ? null : $gallery;
            }

            unset($data['images'], $data['removed_images'], $data['remove_featured_image']);

            $project->update($data);
        });

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        DB::transaction(function () use ($project) {
            if ($project->featured_image) {
                $this->deleteImageIfUnused($project->featured_image, $project->id);
            }

            foreach ($project->gallery ?? [] as $path) {
                $this->deleteImageIfUnused($path, $project->id);
            }

            $project->delete();
        });

        return back()->with('success', 'Project deleted successfully.');
    }

    public function preview(Project $project): Response
    {
        return Inertia::render('Portfolio/Show', [
            'project' => $project,
            'preview' => true,
        ]);
    }

    public function publish(Project $project): RedirectResponse
    {
        $project->update([
            'status' => 'published',
            'published_at' => $project->published_at ?? now(),
        ]);

        return back()->with('success', 'Project published successfully.');
    }

    public function unpublish(Project $project): RedirectResponse
    {
        $project->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Project unpublished successfully.');
    }

    public function toggleFeatured(Project $project): RedirectResponse
    {
        $project->update([
            'is_featured' => ! $project->is_featured,
        ]);

        return back()->with(
            'success',
            $project->is_featured ? 'Project marked as featured.' : 'Project unmarked as featured.'
        );
    }

    private function deleteImageIfUnused(string $path, ?int $exceptProjectId = null): void
    {
        $inUse = Project::query()
            ->when($exceptProjectId, fn ($query) => $query->whereKeyNot($exceptProjectId))
            ->where(function ($query) use ($path) {
                $query->where('featured_image', $path)
                    ->orWhereJsonContains('gallery', $path);
            })
            ->exists();

        if (! $inUse && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'project';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Project::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
