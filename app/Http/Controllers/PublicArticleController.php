<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class PublicArticleController extends Controller
{
    public function index(): Response
    {
        $articles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with('author:id,name')
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Blog/Index', [
            'articles' => $articles,
        ]);
    }

    public function show(Article $article): Response|HttpResponse
    {
        abort_unless(
            $article->status === 'published'
            && $article->published_at !== null
            && $article->published_at->lte(now()),
            404
        );

        $article->load('author:id,name');

        return Inertia::render('Blog/Show', [
            'article' => $article,
        ]);
    }
}
