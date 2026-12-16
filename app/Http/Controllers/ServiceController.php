<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        $categories = \App\Models\ServiceCategory::query()
            ->where('is_visible', true)
            ->with(['services' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredServices = Service::query()
            ->published()
            ->where('is_featured', true)
            ->with('category:id,name')
            ->orderBy('sort_order')
            ->latest('published_at')
            ->limit(6)
            ->get([
                'id', 'title', 'slug', 'short_description', 'cover_image',
                'service_category_id', 'starting_price', 'estimated_duration',
                'is_featured', 'published_at',
            ]);

        return Inertia::render('Services', [
            'categories' => $categories,
            'featuredServices' => $featuredServices,
        ]);
    }

    public function show(Service $service): Response
    {
        abort_unless($service->status === 'published'
            && $service->published_at !== null
            && $service->published_at->lte(now())
            && ($service->category?->is_visible ?? true), 404);

        $service->load('category:id,name');

        return Inertia::render('Services/Show', [
            'service' => $service,
        ]);
    }
}
