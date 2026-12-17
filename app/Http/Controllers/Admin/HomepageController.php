<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomepageSettingsRequest;
use App\Models\HomepageSection;
use App\Models\HomepageSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomepageController extends Controller
{
    public function edit(): Response
    {
        $settings = HomepageSettings::get();

        $sections = HomepageSection::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'section_key',
                'heading',
                'description',
                'is_visible',
                'sort_order',
            ]);

        return Inertia::render('Admin/Homepage/Edit', [
            'settings' => $settings,
            'sections' => $sections,
        ]);
    }

    public function update(UpdateHomepageSettingsRequest $request): RedirectResponse
    {
        $settings = HomepageSettings::get();

        $settings->update($request->validated());

        return redirect()
            ->route('admin.homepage.edit')
            ->with('success', 'Homepage content updated successfully.');
    }

    public function updateSection(Request $request, HomepageSection $homepageSection): RedirectResponse
    {
        $validated = $request->validate([
            'heading' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_visible' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        $homepageSection->update($validated);

        return redirect()
            ->route('admin.homepage.edit')
            ->with('success', 'Homepage section updated successfully.');
    }
}
