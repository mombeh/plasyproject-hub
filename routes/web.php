<?php

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\EnsureUserIsAdmin;



Route::inertia('/', 'Welcome')->name('home');

Route::inertia('/about', 'About')->name('about');

Route::inertia('/portfolio', 'Portfolio')->name('portfolio');

Route::inertia('/learn', 'Learn')->name('learn');

Route::inertia('/services', 'Services')->name('services');

use App\Http\Controllers\ContactController;

Route::inertia('/contact', 'Contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified', EnsureUserIsAdmin::class])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';