<?php

use Illuminate\Support\Facades\Route;
use OpenInTech\PrestashopModuleGenerator\Http\Controllers\GeneratorController;

Route::get('/', [GeneratorController::class, 'index']);
Route::post('/generate', [GeneratorController::class, 'generate']);
Route::post('/preview', [GeneratorController::class, 'preview']);
