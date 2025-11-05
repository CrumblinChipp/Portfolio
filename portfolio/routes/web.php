<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\UserInfoController;
use App\Http\Controllers\LoginController;

// ==========================
// Public Routes
// ==========================

// Public resume homepage
Route::get('/', [ResumeController::class, 'show'])->name('home');
Route::get('/marcelo-resume', [ResumeController::class, 'show'])->name('resume.show');

// AJAX login for floating modal
Route::post('/login-modal', [LoginController::class, 'ajaxLogin'])->name('login.modal');

// login page
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// ==========================
// Protected Routes (require authentication)
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/edit', [UserInfoController::class, 'edit'])->name('edit.page');
    Route::post('/edit', [UserInfoController::class, 'update'])->name('edit.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
