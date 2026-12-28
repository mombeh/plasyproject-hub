
<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseModuleController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\LearningController;
use App\Http\Controllers\Admin\LearningResourceController as AdminLearningResourceController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ProfessionalDocumentController as AdminProfessionalDocumentController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ResourceCategoryController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ServiceEnquiryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearnController;
use App\Http\Controllers\LearningResourceController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfessionalDocumentController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceEnquiryController as PublicServiceEnquiryController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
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
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::post('/services/{service}/enquiries', [PublicServiceEnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('services.enquiries.store');

Route::get('/resources', [LearnController::class, 'resources'])->name('resources');
Route::get('/resources/{learningResource}/download', [LearningResourceController::class, 'download'])
    ->name('resources.download');

Route::get('/cv/download', [ProfessionalDocumentController::class, 'downloadCv'])
    ->name('cv.download');

Route::get('/documents/{professionalDocument}/download', [ProfessionalDocumentController::class, 'download'])
    ->name('documents.download');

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

    // Service Management
    Route::get('dashboard/services', [AdminServiceController::class, 'index'])
        ->name('admin.services.index');
    Route::get('dashboard/services/create', [AdminServiceController::class, 'create'])
        ->name('admin.services.create');
    Route::post('dashboard/services', [AdminServiceController::class, 'store'])
        ->name('admin.services.store');

    Route::get('dashboard/services/categories', [ServiceCategoryController::class, 'index'])
        ->name('admin.services.categories.index');
    Route::post('dashboard/services/categories', [ServiceCategoryController::class, 'store'])
        ->name('admin.services.categories.store');
    Route::put('dashboard/services/categories/{serviceCategory}', [ServiceCategoryController::class, 'update'])
        ->name('admin.services.categories.update');
    Route::delete('dashboard/services/categories/{serviceCategory}', [ServiceCategoryController::class, 'destroy'])
        ->name('admin.services.categories.destroy');

    Route::get('dashboard/services/{service}', [AdminServiceController::class, 'show'])
        ->name('admin.services.show');
    Route::get('dashboard/services/{service}/preview', [AdminServiceController::class, 'preview'])
        ->name('admin.services.preview');
    Route::post('dashboard/services/{service}/publish', [AdminServiceController::class, 'publish'])
        ->name('admin.services.publish');
    Route::post('dashboard/services/{service}/unpublish', [AdminServiceController::class, 'unpublish'])
        ->name('admin.services.unpublish');
    Route::patch('dashboard/services/{service}/featured', [AdminServiceController::class, 'toggleFeatured'])
        ->name('admin.services.toggle-featured');
    Route::get('dashboard/services/{service}/edit', [AdminServiceController::class, 'edit'])
        ->name('admin.services.edit');
    Route::put('dashboard/services/{service}', [AdminServiceController::class, 'update'])
        ->name('admin.services.update');
    Route::delete('dashboard/services/{service}', [AdminServiceController::class, 'destroy'])
        ->name('admin.services.destroy');

    Route::get('dashboard/service-enquiries', [ServiceEnquiryController::class, 'index'])
        ->name('admin.service-enquiries.index');
    Route::get('dashboard/service-enquiries/{serviceEnquiry}', [ServiceEnquiryController::class, 'show'])
        ->name('admin.service-enquiries.show');
    Route::patch('dashboard/service-enquiries/{serviceEnquiry}', [ServiceEnquiryController::class, 'update'])
        ->name('admin.service-enquiries.update');
    Route::delete('dashboard/service-enquiries/{serviceEnquiry}', [ServiceEnquiryController::class, 'destroy'])
        ->name('admin.service-enquiries.destroy');

    // Homepage Content Management
    Route::get('dashboard/homepage', [HomepageController::class, 'edit'])
        ->name('admin.homepage.edit');
    Route::put('dashboard/homepage', [HomepageController::class, 'update'])
        ->name('admin.homepage.update');
    Route::patch('dashboard/homepage/sections/{homepageSection}', [HomepageController::class, 'updateSection'])
        ->name('admin.homepage.sections.update');

    // Professional Documents (CV, Portfolio, etc.)
    Route::get('dashboard/documents', [AdminProfessionalDocumentController::class, 'index'])
        ->name('admin.documents.index');
    Route::get('dashboard/documents/create', [AdminProfessionalDocumentController::class, 'create'])
        ->name('admin.documents.create');
    Route::post('dashboard/documents', [AdminProfessionalDocumentController::class, 'store'])
        ->name('admin.documents.store');
    Route::get('dashboard/documents/{professionalDocument}/edit', [AdminProfessionalDocumentController::class, 'edit'])
        ->name('admin.documents.edit');
    Route::put('dashboard/documents/{professionalDocument}', [AdminProfessionalDocumentController::class, 'update'])
        ->name('admin.documents.update');
    Route::delete('dashboard/documents/{professionalDocument}', [AdminProfessionalDocumentController::class, 'destroy'])
        ->name('admin.documents.destroy');
    Route::post('dashboard/documents/{professionalDocument}/publish', [AdminProfessionalDocumentController::class, 'publish'])
        ->name('admin.documents.publish');
    Route::post('dashboard/documents/{professionalDocument}/unpublish', [AdminProfessionalDocumentController::class, 'unpublish'])
        ->name('admin.documents.unpublish');
    Route::post('dashboard/documents/{professionalDocument}/primary-cv', [AdminProfessionalDocumentController::class, 'setPrimaryCv'])
        ->name('admin.documents.primary-cv');

    // Resource Categories
    Route::get('dashboard/resources/categories', [ResourceCategoryController::class, 'index'])
        ->name('admin.resources.categories.index');
    Route::get('dashboard/resources/categories/create', [ResourceCategoryController::class, 'create'])
        ->name('admin.resources.categories.create');
    Route::post('dashboard/resources/categories', [ResourceCategoryController::class, 'store'])
        ->name('admin.resources.categories.store');
    Route::get('dashboard/resources/categories/{resourceCategory}/edit', [ResourceCategoryController::class, 'edit'])
        ->name('admin.resources.categories.edit');
    Route::put('dashboard/resources/categories/{resourceCategory}', [ResourceCategoryController::class, 'update'])
        ->name('admin.resources.categories.update');
    Route::delete('dashboard/resources/categories/{resourceCategory}', [ResourceCategoryController::class, 'destroy'])
        ->name('admin.resources.categories.destroy');

    Route::patch('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'update'])
        ->name('enquiries.update');
    Route::delete('dashboard/enquiries/{contactEnquiry}', [ContactEnquiryController::class, 'destroy'])
        ->name('enquiries.destroy');
});

require __DIR__.'/settings.php';
