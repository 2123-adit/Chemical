<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\MaterialController;
use App\Http\Controllers\Web\UserController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Materials management
    Route::resource('materials', MaterialController::class);
    
    // QR Code routes
    Route::get('/materials/{material}/qrcode', [MaterialController::class, 'generateQRCode'])->name('materials.qrcode');
    
    // User management (admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        
        // Email notifications
        Route::post('/admin/send-expired-notifications', [DashboardController::class, 'sendExpiredNotifications'])->name('admin.send-expired-notifications');
    });
});
