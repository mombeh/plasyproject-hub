<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Course;
use App\Models\Project;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $articles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get([
                'id',
                'title',
                'slug',
                'excerpt',
                'cover_image',
                'category',
                'published_at',
            ]);

        $portfolioProjects = Project::query()
            ->published()
            ->latest('published_at')
            ->limit(4)
            ->get([
                'id',
                'title',
                'slug',
                'excerpt',
                'description',
                'category',
            ]);

        $featuredCourses = Course::query()
            ->published()
            ->with('category:id,name')
            ->latest('published_at')
            ->limit(4)
            ->get([
                'id',
                'title',
                'slug',
                'excerpt',
                'description',
                'difficulty',
                'course_category_id',
            ]);

        $featuredServices = Service::query()
            ->published()
            ->where('is_featured', true)
            ->latest('published_at')
            ->limit(4)
            ->get([
                'id',
                'title',
                'slug',
                'short_description',
                'cover_image',
                'starting_price',
                'estimated_duration',
            ]);

        return Inertia::render('Welcome', [
            'latestArticles' => $articles,
            'portfolioProjects' => $portfolioProjects,
            'featuredCourses' => $featuredCourses,
            'featuredServices' => $featuredServices,
        ]);
    }
}
