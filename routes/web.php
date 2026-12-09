
<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


Route::get('/', HomeController::class)->name('home');
Route::inertia('/about', 'About')->name('about');
Route::inertia('/portfolio', 'Portfolio')->name('portfolio');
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

    Route::get('dashboard/enquiries', [ContactEnquiryController::class, 'index'])
        ->name('enquiries.index');
    Route::get('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'show'])
        ->name('enquiries.show');
    Route::patch('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'update'])
        ->name('enquiries.update');
    Route::delete('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'destroy'])
        ->name('enquiries.destroy');
});

require __DIR__.'/settings.php';
