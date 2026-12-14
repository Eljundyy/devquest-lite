<?php

use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    
    Route::middleware('admin')->group(function () {
        Route::resource('challenges', ChallengeController::class)
        ->except(['index', 'show']);
    });

    Route::resource('challenges', ChallengeController::class)
    ->only(['index', 'show']);

    Route::post('/challenges/{challenge}/submit', [SubmissionController::class, 'store'])
    ->name('submissions.store');
});

require __DIR__.'/auth.php';
