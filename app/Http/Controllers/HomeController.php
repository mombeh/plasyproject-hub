<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Course;
use App\Models\HomepageSection;
use App\Models\HomepageSettings;
use App\Models\ProfessionalDocument;
use App\Models\Project;
use App\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $settings = HomepageSettings::get();

        $visibleSections = HomepageSection::query()
            ->visible()
            ->pluck('section_key')
            ->all();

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

        $articles = [];
        $portfolioProjects = [];
        $featuredCourses = [];
        $featuredServices = [];

        if (in_array('articles', $visibleSections)) {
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
        }

        if (in_array('projects', $visibleSections)) {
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
        }

        if (in_array('learning', $visibleSections)) {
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
        }

        if (in_array('services', $visibleSections)) {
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
        }

        $primaryCv = ProfessionalDocument::query()
            ->published()
            ->primaryCv()
            ->first([
                'id',
                'title',
                'slug',
                'original_filename',
                'file_type',
                'file_size',
            ]);

        return Inertia::render('Welcome', [
            'homepageSettings' => $settings,
            'visibleSections' => $visibleSections,
            'sections' => $sections,
            'latestArticles' => $articles,
            'portfolioProjects' => $portfolioProjects,
            'featuredCourses' => $featuredCourses,
            'featuredServices' => $featuredServices,
            'primaryCv' => $primaryCv,
        ]);
    }
}
