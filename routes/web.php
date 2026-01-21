<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Authentication Routes - DI LUAR middleware
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes - DI LUAR middleware
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes - DI LUAR middleware
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/leaderboard', [HomeController::class, 'leaderboard'])->name('leaderboard');

// Protected Routes (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    
    // Game Routes
    Route::prefix('game')->group(function () {
        Route::post('/start', [GameController::class, 'start'])->name('game.start');
        Route::get('/play', [GameController::class, 'play'])->name('game.play');
        Route::post('/answer', [GameController::class, 'answer'])->name('game.answer');
        Route::get('/history', [GameController::class, 'history'])->name('game.history');
        Route::post('/submit-all', [GameController::class, 'submitAll'])->name('game.submitAll');
        Route::get('/play-all', [GameController::class, 'playAll'])->name('game.playAll');
        Route::get('/get-question', [GameController::class, 'getQuestion'])->name('game.getQuestion');
    });

    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Categories
        Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
        Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
        
        // Questions
        Route::get('/questions', [AdminController::class, 'questions'])->name('admin.questions');
        Route::post('/questions', [AdminController::class, 'storeQuestion'])->name('admin.questions.store');
        Route::put('/questions/{question}', [AdminController::class, 'updateQuestion'])->name('admin.questions.update');
        Route::delete('/questions/{question}', [AdminController::class, 'destroyQuestion'])->name('admin.questions.destroy');
    });
});

// Fallback route
Route::fallback(function () {
    return redirect()->route('home');
});