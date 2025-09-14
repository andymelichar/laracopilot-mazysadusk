<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\MemberController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin Authentication Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Panel Routes (Protected by session check in controller)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/members', [AdminController::class, 'members'])->name('members');
    Route::get('/attendance', [AdminController::class, 'attendance'])->name('attendance');
    Route::get('/music', [AdminController::class, 'music'])->name('music');
    Route::get('/finances', [AdminController::class, 'finances'])->name('finances');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/communications', [AdminController::class, 'communications'])->name('communications');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

// Member Portal Routes
Route::prefix('member')->name('member.')->group(function () {
    Route::get('/login', [MemberController::class, 'showLogin'])->name('login');
    Route::post('/login', [MemberController::class, 'login']);
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/music', [MemberController::class, 'music'])->name('music');
    Route::get('/attendance', [MemberController::class, 'attendance'])->name('attendance');
    Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::get('/payments', [MemberController::class, 'payments'])->name('payments');
    Route::post('/logout', [MemberController::class, 'logout'])->name('logout');
});