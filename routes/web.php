<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\HostelController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Student Auth Routes
Route::prefix('student')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');
    Route::post('/login', [StudentAuthController::class, 'login']);
    Route::get('/register', [StudentAuthController::class, 'showRegisterForm'])->name('student.register');
    Route::post('/register', [StudentAuthController::class, 'register']);
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

    // Student Dashboard & Applications
    Route::middleware('auth:student')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
        Route::post('/apply', [ApplicationController::class, 'store'])->name('student.apply');
    });
});

// Admin Dashboard & Management (Standard Auth)
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('hostels', HostelController::class);
    Route::resource('rooms', RoomController::class);

    Route::get('/applications', [AllocationController::class, 'index'])->name('admin.applications');
    Route::post('/allocate', [AllocationController::class, 'allocate'])->name('admin.allocate');
});

// Redirect default dashboard to admin.dashboard or student.dashboard
Route::get('/dashboard', function () {
    if (auth()->guard('student')->check()) {
        return redirect()->route('student.dashboard');
    }
    return redirect()->route('admin.dashboard');
})->middleware(['auth:web,student'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
