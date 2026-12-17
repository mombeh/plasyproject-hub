<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreResourceCategoryRequest;
use App\Http\Requests\Admin\UpdateResourceCategoryRequest;
use App\Models\ResourceCategory;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ResourceCategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Resources/Categories/Index', [
            'categories' => ResourceCategory::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Resources/Categories/Create');
    }

    public function store(StoreResourceCategoryRequest $request): RedirectResponse
    {
        ResourceCategory::create($request->validated());

        return redirect()
            ->route('admin.resources.categories.index')
            ->with('success', 'Resource category created successfully.');
    }

    public function edit(ResourceCategory $resourceCategory): Response
    {
        return Inertia::render('Admin/Resources/Categories/Edit', [
            'category' => $resourceCategory,
        ]);
    }

    public function update(UpdateResourceCategoryRequest $request, ResourceCategory $resourceCategory): RedirectResponse
    {
        $resourceCategory->update($request->validated());

        return redirect()
            ->route('admin.resources.categories.index')
            ->with('success', 'Resource category updated successfully.');
    }

    public function destroy(ResourceCategory $resourceCategory): RedirectResponse
    {
        // Check if category has associated resources
        $resourcesCount = $resourceCategory->resources()->count();

        if ($resourcesCount > 0) {
            return back()->withErrors([
                'category' => "Cannot delete category '{$resourceCategory->name}' because it has {$resourcesCount} associated resource(s). Please reassign or delete those resources first.",
            ]);
        }

        $resourceCategory->delete();

        return back()->with('success', 'Resource category deleted successfully.');
    }
}
