<?php

use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::inertia('/about', 'About')->name('about');

Route::inertia('/portfolio', 'Portfolio')->name('portfolio');

Route::inertia('/learn', 'Learn')->name('learn');

Route::inertia('/services', 'Services')->name('services');

Route::inertia('/contact', 'Contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified', EnsureUserIsAdmin::class])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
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
