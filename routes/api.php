<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\CollectionController;

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
});

// ==========================================
// DEFAULT LARAVEL USER ROUTE
// ==========================================

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ==========================================
// MEDIA ROUTES
// ==========================================

// Public catalog
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{id}', [MediaController::class, 'show']);

// Creator Studio - Creator only
Route::middleware(['auth:api', 'role:creator'])->group(function () {
    Route::post('/media', [MediaController::class, 'store']);
    Route::put('/media/{id}', [MediaController::class, 'update']);
    Route::patch('/media/{id}', [MediaController::class, 'update']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);
});

// ==========================================
// USER COLLECTION ROUTES
// ==========================================

Route::get('/users/{userId}/collection', [CollectionController::class, 'index']);

Route::post('/users/{userId}/collection/{mediaId}', [CollectionController::class, 'attach']);

Route::delete('/users/{userId}/collection/{mediaId}', [CollectionController::class, 'detach']);
