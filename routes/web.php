<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/services/clinic', function () {
    return view('public.clinic', [
        'clinic' => __('content.programs.clinic'),
    ]);
})->name('services.clinic');

Route::view('/homeschooling', 'feature-placeholder')
    ->middleware('feature-flag:homeschooling_next_year')
    ->name('homeschooling.index');

Route::view('/reinforcement', 'feature-placeholder')
    ->middleware('feature-flag:reinforcement_courses')
    ->name('reinforcement.index');

Route::view('/general-services', 'feature-placeholder')
    ->middleware('feature-flag:general_services')
    ->name('general-services.index');
