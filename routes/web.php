
<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseModuleController;
use App\Http\Controllers\Admin\LearningController;
use App\Http\Controllers\Admin\LearningResourceController as AdminLearningResourceController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearnController;
use App\Http\Controllers\LearningResourceController;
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
Route::get('/learn', [LearnController::class, 'index'])->name('learn');
Route::get('/learn/courses/{course:slug}', [LearnController::class, 'course'])
    ->name('learn.courses.show');
Route::get('/learn/courses/{course:slug}/lessons/{lesson:slug}', [LearnController::class, 'lesson'])
    ->name('learn.lessons.show');
Route::get('/learn/resources/{learningResource}/download', [LearningResourceController::class, 'download'])
    ->name('learn.resources.download');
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

    // Learning Management System
    Route::get('dashboard/learning', [LearningController::class, 'index'])
        ->name('admin.learning.index');

    Route::get('dashboard/learning/categories', [CourseCategoryController::class, 'index'])
        ->name('admin.learning.categories.index');
    Route::post('dashboard/learning/categories', [CourseCategoryController::class, 'store'])
        ->name('admin.learning.categories.store');
    Route::put('dashboard/learning/categories/{category}', [CourseCategoryController::class, 'update'])
        ->name('admin.learning.categories.update');
    Route::delete('dashboard/learning/categories/{category}', [CourseCategoryController::class, 'destroy'])
        ->name('admin.learning.categories.destroy');

    Route::get('dashboard/learning/courses', [CourseController::class, 'index'])
        ->name('admin.learning.courses.index');
    Route::get('dashboard/learning/courses/create', [CourseController::class, 'create'])
        ->name('admin.learning.courses.create');
    Route::post('dashboard/learning/courses', [CourseController::class, 'store'])
        ->name('admin.learning.courses.store');
    Route::get('dashboard/learning/courses/{course}', [CourseController::class, 'show'])
        ->name('admin.learning.courses.show');
    Route::get('dashboard/learning/courses/{course}/preview', [CourseController::class, 'preview'])
        ->name('admin.learning.courses.preview');
    Route::post('dashboard/learning/courses/{course}/publish', [CourseController::class, 'publish'])
        ->name('admin.learning.courses.publish');
    Route::post('dashboard/learning/courses/{course}/unpublish', [CourseController::class, 'unpublish'])
        ->name('admin.learning.courses.unpublish');
    Route::patch('dashboard/learning/courses/{course}/featured', [CourseController::class, 'toggleFeatured'])
        ->name('admin.learning.courses.toggle-featured');
    Route::get('dashboard/learning/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('admin.learning.courses.edit');
    Route::put('dashboard/learning/courses/{course}', [CourseController::class, 'update'])
        ->name('admin.learning.courses.update');
    Route::delete('dashboard/learning/courses/{course}', [CourseController::class, 'destroy'])
        ->name('admin.learning.courses.destroy');

    Route::post('dashboard/learning/courses/{course}/modules', [CourseModuleController::class, 'store'])
        ->name('admin.learning.modules.store');
    Route::put('dashboard/learning/courses/{course}/modules/{module}', [CourseModuleController::class, 'update'])
        ->name('admin.learning.modules.update');
    Route::delete('dashboard/learning/courses/{course}/modules/{module}', [CourseModuleController::class, 'destroy'])
        ->name('admin.learning.modules.destroy');
    Route::patch('dashboard/learning/courses/{course}/modules/reorder', [CourseModuleController::class, 'reorder'])
        ->name('admin.learning.modules.reorder');
    Route::post('dashboard/learning/courses/{course}/modules/{module}/publish', [CourseModuleController::class, 'publish'])
        ->name('admin.learning.modules.publish');
    Route::post('dashboard/learning/courses/{course}/modules/{module}/unpublish', [CourseModuleController::class, 'unpublish'])
        ->name('admin.learning.modules.unpublish');

    Route::get('dashboard/learning/courses/{course}/modules/{module}/lessons/create', [LessonController::class, 'create'])
        ->name('admin.learning.lessons.create');
    Route::post('dashboard/learning/courses/{course}/modules/{module}/lessons', [LessonController::class, 'store'])
        ->name('admin.learning.lessons.store');
    Route::get('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}/edit', [LessonController::class, 'edit'])
        ->name('admin.learning.lessons.edit');
    Route::get('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}/preview', [LessonController::class, 'preview'])
        ->name('admin.learning.lessons.preview');
    Route::put('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}', [LessonController::class, 'update'])
        ->name('admin.learning.lessons.update');
    Route::delete('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}', [LessonController::class, 'destroy'])
        ->name('admin.learning.lessons.destroy');
    Route::patch('dashboard/learning/courses/{course}/modules/{module}/lessons/reorder', [LessonController::class, 'reorder'])
        ->name('admin.learning.lessons.reorder');
    Route::post('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}/publish', [LessonController::class, 'publish'])
        ->name('admin.learning.lessons.publish');
    Route::post('dashboard/learning/courses/{course}/modules/{module}/lessons/{lesson}/unpublish', [LessonController::class, 'unpublish'])
        ->name('admin.learning.lessons.unpublish');

    Route::get('dashboard/learning/resources', [AdminLearningResourceController::class, 'index'])
        ->name('admin.learning.resources.index');
    Route::get('dashboard/learning/resources/create', [AdminLearningResourceController::class, 'create'])
        ->name('admin.learning.resources.create');
    Route::post('dashboard/learning/resources', [AdminLearningResourceController::class, 'store'])
        ->name('admin.learning.resources.store');
    Route::get('dashboard/learning/resources/{learningResource}/edit', [AdminLearningResourceController::class, 'edit'])
        ->name('admin.learning.resources.edit');
    Route::put('dashboard/learning/resources/{learningResource}', [AdminLearningResourceController::class, 'update'])
        ->name('admin.learning.resources.update');
    Route::delete('dashboard/learning/resources/{learningResource}', [AdminLearningResourceController::class, 'destroy'])
        ->name('admin.learning.resources.destroy');
    Route::post('dashboard/learning/resources/{learningResource}/publish', [AdminLearningResourceController::class, 'publish'])
        ->name('admin.learning.resources.publish');
    Route::post('dashboard/learning/resources/{learningResource}/unpublish', [AdminLearningResourceController::class, 'unpublish'])
        ->name('admin.learning.resources.unpublish');

    Route::patch('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'update'])
        ->name('enquiries.update');
    Route::delete('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'destroy'])
        ->name('enquiries.destroy');
});

require __DIR__.'/settings.php';
