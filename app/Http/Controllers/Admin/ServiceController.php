<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services/Index', [
            'services' => Service::query()
                ->with('category:id,name')
                ->latest('updated_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Services/Create', [
            'categories' => ServiceCategory::query()
                ->where('is_visible', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $data['user_id'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title']);
            $data['is_featured'] = $request->boolean('is_featured');

            $data['sort_order'] = $data['sort_order'] ?? 0;

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null;

            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('services/cover', 'public');
            }

            Service::create($data);
        });

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function show(Service $service): Response
    {
        $service->load('category:id,name');

        return Inertia::render('Admin/Services/Show', [
            'service' => $service,
        ]);
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('Admin/Services/Edit', [
            'service' => $service,
            'categories' => ServiceCategory::query()
                ->where('is_visible', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'name', 'slug']),
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        DB::transaction(function () use ($request, $service) {
            $data = $request->validated();

            $data['slug'] = $this->uniqueSlug(
                $data['slug'] ?? $service->slug,
                $service->id
            );
            $data['is_featured'] = $request->boolean('is_featured');

            $data['sort_order'] = $data['sort_order'] ?? 0;

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? $service->published_at ?? now())
                : null;

            if ($request->hasFile('cover_image')) {
                if ($service->cover_image) {
                    $this->deleteImageIfUnused($service->cover_image, $service->id);
                }

                $data['cover_image'] = $request->file('cover_image')->store('services/cover', 'public');
            } elseif ($request->boolean('remove_cover_image') && $service->cover_image) {
                $this->deleteImageIfUnused($service->cover_image, $service->id);
                $data['cover_image'] = null;
            }

            unset($data['remove_cover_image']);

            $service->update($data);
        });

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        DB::transaction(function () use ($service) {
            if ($service->cover_image) {
                $this->deleteImageIfUnused($service->cover_image, $service->id);
            }

            $service->delete();
        });

        return back()->with('success', 'Service deleted successfully.');
    }

    public function preview(Service $service): Response
    {
        $service->load('category:id,name');

        return Inertia::render('Services/Show', [
            'service' => $service,
            'preview' => true,
        ]);
    }

    public function publish(Service $service): RedirectResponse
    {
        $service->update([
            'status' => 'published',
            'published_at' => $service->published_at ?? now(),
        ]);

        return back()->with('success', 'Service published successfully.');
    }

    public function unpublish(Service $service): RedirectResponse
    {
        $service->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Service unpublished successfully.');
    }

    public function toggleFeatured(Service $service): RedirectResponse
    {
        $service->update([
            'is_featured' => ! $service->is_featured,
        ]);

        return back()->with(
            'success',
            $service->is_featured ? 'Service marked as featured.' : 'Service unmarked as featured.'
        );
    }

    private function deleteImageIfUnused(string $path, ?int $exceptServiceId = null): void
    {
        $inUse = Service::query()
            ->when($exceptServiceId, fn ($query) => $query->whereKeyNot($exceptServiceId))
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
            $base = 'service';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Service::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
