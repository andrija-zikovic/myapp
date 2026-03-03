<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\JobRequestController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ReviewController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/jobs', [JobRequestController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobRequest}', [JobRequestController::class, 'show'])->name('jobs.show');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile-edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile-edit', [ProfileController::class, 'update'])->name('profile.update');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/start/{user}', [MessageController::class, 'startConversation'])->name('messages.start');

    // Tradesperson-only routes
    Route::middleware('tradesperson')->group(function () {
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
        Route::post('/jobs/{jobRequest}/offers', [OfferController::class, 'store'])->name('offers.store');
    });

    // Customer-only routes
    Route::middleware('customer')->group(function () {
        Route::get('/jobs/create/new', [JobRequestController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobRequestController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{jobRequest}/edit', [JobRequestController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{jobRequest}', [JobRequestController::class, 'update'])->name('jobs.update');
        Route::post('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
        Route::post('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
        Route::post('/jobs/{jobRequest}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });
});
