<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::inertia('/about', 'About')->name('about');

Route::inertia('/portfolio', 'Portfolio')->name('portfolio');

Route::inertia('/learn', 'Learn')->name('learn');

Route::inertia('/services', 'Services')->name('services');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';