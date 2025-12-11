<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\AdminController as AdminManagementController;
use App\Http\Controllers\Admin\VoteController as AdminVoteController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\VoteController as UserVoteController;

// Landing Page
Route::get('/', function () {
    return view('index');
})->name('home');

// Authentication Routes
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Menu Management
    Route::resource('menus', AdminMenuController::class);

    // Admin Management
    Route::resource('admins', AdminManagementController::class);

    // Votes Result
    Route::get('/votes', [AdminVoteController::class, 'index'])->name('votes.index');
});

// User Routes
Route::prefix('dashboard')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/vote', [UserVoteController::class, 'vote'])->name('vote');
    Route::get('/history', [UserVoteController::class, 'history'])->name('history');
});
