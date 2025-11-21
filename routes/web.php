<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Route tanpa middleware
Route::get('/home', [HomeController::class, 'index']);

// Admin routes
Route::prefix('admin')->group(function () {
    // Admin login route with name 'admin.login'
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.authenticate');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected admin routes using admin middleware
    Route::middleware(['authadmin'])->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Add more protected admin routes here
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
    });
});

// Regular user routes with Laravel's default auth middleware
Route::middleware(['auth'])->group(function () {
    // Hanya user yang sudah login (middleware auth)
    Route::get('/dashboard', [HomeController::class, 'dashboard']);
});


