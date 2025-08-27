<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\AdminController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'publicRegister']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication endpoints
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Material management endpoints
    Route::get('/materials/poll', [MaterialController::class, 'poll']); // Long polling (before resource)
    Route::get('/materials-statistics', [MaterialController::class, 'statistics']);
    Route::get('/materials/{id}/qr', [MaterialController::class, 'generateQR']);
    Route::apiResource('materials', MaterialController::class)->names([
        'index' => 'api.materials.index',
        'store' => 'api.materials.store',
        'show' => 'api.materials.show',
        'update' => 'api.materials.update',
        'destroy' => 'api.materials.destroy',
    ]);
    
    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::post('/admin/register', [AuthController::class, 'register']); // Admin create new user
        Route::prefix('admin')->group(function () {
            // User management
            Route::get('/users', [AdminController::class, 'users']);
            Route::get('/users/{id}', [AdminController::class, 'showUser']);
            Route::put('/users/{id}', [AdminController::class, 'updateUser']);
            Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
            
            // Material override
            Route::put('/materials/{id}/override', [AdminController::class, 'overrideMaterial']);
            
            // Dashboard analytics
            Route::get('/dashboard/stats', [AdminController::class, 'dashboardStats']);
            
            // Email notifications
            Route::post('/notifications/expired-materials', [AdminController::class, 'sendExpiredNotifications']);
        });
    });
});
