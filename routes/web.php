<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

$prefix = config('prestashop-generator.routes.prefix', 'prestashop-generator');

Route::get('/', fn () => redirect("/{$prefix}"))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
