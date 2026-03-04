<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CampingEquipmentController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\Admin\BookingApprovalController;

/*
|--------------------------------------------------------------------------
| PUBLIC API
|--------------------------------------------------------------------------
*/
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/equipments', [CampingEquipmentController::class, 'index']);
Route::get('/equipments/{slug}', [CampingEquipmentController::class, 'show']);

/*
|--------------------------------------------------------------------------
| AUTH API
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| USER API (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| ADMIN API
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth:sanctum', 'admin'])
    ->group(function () {

        // Category & Equipment dikelola admin
        Route::apiResource('categories', CategoryController::class)
            ->except(['index', 'show']);

        Route::apiResource('equipments', CampingEquipmentController::class)
            ->except(['index', 'show']);

        // Approval booking
        Route::patch('/bookings/{booking}/approve', [BookingApprovalController::class, 'approve']);
        Route::patch('/bookings/{booking}/reject', [BookingApprovalController::class, 'reject']);
    });
