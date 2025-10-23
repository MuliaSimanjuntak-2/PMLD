<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PentestController;
use App\Http\Controllers\Admin\DashboardController;

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('pentest.index');
        }
    }
    return redirect()->route('login');
})->name('welcome');

// Test route to debug
Route::get('/debug', function () {
    return response()->json([
        'auth_check' => auth()->check(),
        'user' => auth()->user(),
        'routes' => [
            'admin.dashboard' => route('admin.dashboard'),
            'pentest.index' => route('pentest.index'),
            'login' => route('login')
        ]
    ]);
});

// Authentication Routes - NO guest middleware to avoid conflicts
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Simple test login route
Route::get('/simple-login', function () {
    return view('auth.login');
});

// Test login form
Route::get('/test-login', function () {
    return view('test-login');
});

// Debug page
Route::get('/debug-csrf', function () {
    return view('debug');
});

// Test CSRF endpoint
Route::post('/test-csrf', function () {
    return back()->with('status', 'CSRF Test Successful! Token is working.');
});

// Logout route - accessible by authenticated users
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// User Routes (Role: user)
Route::middleware(['auth', 'role:user'])->group(function () {
    // Pentest request management
    Route::get('/pentest', [PentestController::class, 'index'])->name('pentest.index');
    Route::get('/pentest/create', [PentestController::class, 'create'])->name('pentest.create');
    Route::get('/pentest/request', [PentestController::class, 'request'])->name('pentest.request');
    Route::get('/pentest/history', [PentestController::class, 'history'])->name('pentest.history');
    Route::post('/pentest', [PentestController::class, 'store'])->name('pentest.store');
    Route::get('/pentest/{id}', [PentestController::class, 'show'])->name('pentest.show')->where('id', '[0-9]+');
    Route::delete('/pentest/{id}', [PentestController::class, 'destroy'])->name('pentest.destroy')->where('id', '[0-9]+');
});

// Admin Routes (Role: admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [DashboardController::class, 'users'])->name('admin.users');
    Route::get('/admin/pentest', [DashboardController::class, 'pentest'])->name('admin.pentest');
    Route::put('/admin/users/{user}/toggle-status', [DashboardController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
    Route::put('/admin/users/{user}/change-role', [DashboardController::class, 'changeUserRole'])->name('admin.users.change-role');
});
