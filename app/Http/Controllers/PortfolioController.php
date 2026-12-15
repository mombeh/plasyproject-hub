<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()
            ->published()
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->get([
                'id',
                'title',
                'slug',
                'excerpt',
                'description',
                'featured_image',
                'category',
                'technologies',
                'problem',
                'approach',
                'results',
                'is_featured',
                'published_at',
            ]);

        return Inertia::render('Portfolio', [
            'projects' => $projects,
        ]);
    }

    public function show(Project $project): Response|HttpResponse
    {
        abort_unless(
            $project->status === 'published'
            && $project->published_at !== null
            && $project->published_at->lte(now()),
            404
        );

        return Inertia::render('Portfolio/Show', [
            'project' => $project,
        ]);
    }
}
