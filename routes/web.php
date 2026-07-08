<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CouplePairController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\BenchmarkController;
use Illuminate\Support\Facades\Route;

// Root redirect ke dashboard atau login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Semua route admin dilindungi auth middleware
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Browse & Detail Pasangan
    Route::get('/pairs', [CouplePairController::class, 'index'])->name('pairs.index');
    Route::get('/pairs/{id}', [CouplePairController::class, 'show'])->name('pairs.show');

    // Search & Filter
    Route::get('/search', [CouplePairController::class, 'search'])->name('pairs.search');

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    // Prediction
    Route::get('/prediction', [PredictionController::class, 'form'])->name('prediction');
    Route::post('/prediction', [PredictionController::class, 'predict'])->name('prediction.predict');

    // Benchmark
    Route::get('/benchmark', [BenchmarkController::class, 'index'])->name('benchmark');
    Route::post('/benchmark/run', [BenchmarkController::class, 'run'])->name('benchmark.run');
    Route::post('/cache/flush', [BenchmarkController::class, 'flush'])->name('cache.flush');
});

require __DIR__ . '/auth.php';
