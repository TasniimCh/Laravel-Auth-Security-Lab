<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/* Authentication Routes */
// Public routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'welcome']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
