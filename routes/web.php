
<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::inertia('/about', 'About')->name('about');
Route::get('/portfolio', [PortfolioController::class, 'index'])
    ->name('portfolio');
Route::get('/portfolio/{project:slug}', [PortfolioController::class, 'show'])
    ->name('portfolio.show');
Route::inertia('/learn', 'Learn')->name('learn');
Route::inertia('/services', 'Services')->name('services');

Route::get('/blog', [PublicArticleController::class, 'index'])
    ->name('blog.index');
Route::get('/blog/{article:slug}', [PublicArticleController::class, 'show'])
    ->name('blog.show');

Route::inertia('/contact', 'Contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified', EnsureUserIsAdmin::class])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('dashboard/blog', [ArticleController::class, 'index'])
        ->name('admin.articles.index');
    Route::get('dashboard/blog/create', [ArticleController::class, 'create'])
        ->name('admin.articles.create');
    Route::post('dashboard/blog', [ArticleController::class, 'store'])
        ->name('admin.articles.store');
    Route::get('dashboard/blog/{article}/edit', [ArticleController::class, 'edit'])
        ->name('admin.articles.edit');
    Route::put('dashboard/blog/{article}', [ArticleController::class, 'update'])
        ->name('admin.articles.update');
    Route::delete('dashboard/blog/{article}', [ArticleController::class, 'destroy'])
        ->name('admin.articles.destroy');

    Route::get('dashboard/portfolio', [ProjectController::class, 'index'])
        ->name('admin.projects.index');
    Route::get('dashboard/portfolio/create', [ProjectController::class, 'create'])
        ->name('admin.projects.create');
    Route::post('dashboard/portfolio', [ProjectController::class, 'store'])
        ->name('admin.projects.store');
    Route::get('dashboard/portfolio/{project}/preview', [ProjectController::class, 'preview'])
        ->name('admin.projects.preview');
    Route::post('dashboard/portfolio/{project}/publish', [ProjectController::class, 'publish'])
        ->name('admin.projects.publish');
    Route::post('dashboard/portfolio/{project}/unpublish', [ProjectController::class, 'unpublish'])
        ->name('admin.projects.unpublish');
    Route::patch('dashboard/portfolio/{project}/featured', [ProjectController::class, 'toggleFeatured'])
        ->name('admin.projects.toggle-featured');
    Route::get('dashboard/portfolio/{project}/edit', [ProjectController::class, 'edit'])
        ->name('admin.projects.edit');
    Route::put('dashboard/portfolio/{project}', [ProjectController::class, 'update'])
        ->name('admin.projects.update');
    Route::delete('dashboard/portfolio/{project}', [ProjectController::class, 'destroy'])
        ->name('admin.projects.destroy');

    Route::patch('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'update'])
        ->name('enquiries.update');
    Route::delete('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'destroy'])
        ->name('enquiries.destroy');
});

require __DIR__.'/settings.php';
