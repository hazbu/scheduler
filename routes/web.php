<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ActivityController::class, 'index'])->name('dashboard');
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');

    // Staff: CRUD activities
    Route::middleware('role:staff')->group(function () {
        Route::resource('activities', ActivityController::class)->except(['index', 'show']);
    });

    // Kepala: Confirm attendance
    Route::middleware('role:kepala')->group(function () {
        Route::post('/activities/{activity}/confirm', [ActivityController::class, 'confirm'])->name('activities.confirm');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
