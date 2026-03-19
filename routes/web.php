<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleHistoryController;
use Illuminate\Support\Facades\Route;

$prefix = config('prestashop-generator.routes.prefix', 'prestashop-generator');

Route::get('/', fn () => redirect("/{$prefix}"))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('modules')->group(function () {
        Route::get('/', [ModuleHistoryController::class, 'index'])->name('modules.index');
        Route::get('/{module}', [ModuleHistoryController::class, 'show'])->name('modules.show');
        Route::post('/{module}/regenerate', [ModuleHistoryController::class, 'regenerate'])->name('modules.regenerate');
        Route::delete('/{module}', [ModuleHistoryController::class, 'destroy'])->name('modules.destroy');
    });
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
