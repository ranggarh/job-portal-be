<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public Routes (Guest)
// =====================================
Route::get('/job-listings', [JobListingController::class, 'index']);
Route::get('/job-listings/{id}', [JobListingController::class, 'show']);

// Auth (Guest)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// =====================================
// Protected Routes (Login role apapun)
// =====================================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});

// =====================================
// Employer Only
// =====================================
Route::middleware(['auth:sanctum', 'role:2'])->group(function () {
    Route::post('/job-listings', [JobListingController::class, 'store']);
    Route::put('/job-listings/{id}', [JobListingController::class, 'update']);
    Route::delete('/job-listings/{id}', [JobListingController::class, 'destroy']);
    Route::post('/job-listings/{id}/restore', [JobListingController::class, 'restore']);
    Route::get('/job-listings/{id}/audit-trail', [JobListingController::class, 'auditTrail']);
    Route::get('/job-categories', [JobCategoryController::class, 'index']);
    Route::post('/job-categories', [JobCategoryController::class, 'store']);
    Route::put('/job-categories/{id}', [JobCategoryController::class, 'update']);
    Route::delete('/job-categories/{id}', [JobCategoryController::class, 'destroy']);
    Route::post('/job-categories/{id}/restore', [JobCategoryController::class, 'restore']);

    Route::post('/job-listings/import-excel', [JobListingController::class, 'importExcel']);
    Route::post('/job-listings/export-excel', [JobListingController::class, 'exportExcel']);
    
});

// =====================================
// Job Seeker Only
// =====================================
Route::middleware(['auth:sanctum', 'role:3'])->group(function () {
    Route::post('/applications', [ApplicationController::class, 'store']);
    Route::put('/applications/{id}', [ApplicationController::class, 'update']);
    Route::delete('/applications/{id}', [ApplicationController::class, 'destroy']);
    Route::post('/applications/{id}/restore', [ApplicationController::class, 'restore']);
    Route::get('/applications/{id}/audit-trail', [ApplicationController::class, 'auditTrail']);
});

// =====================================
// Admin Only
// =====================================
Route::middleware(['auth:sanctum', 'role:1'])->group(function () {
    Route::get('/roles', [RoleController::class, 'index']);
    Route::post('/roles', [RoleController::class, 'store']);
    Route::put('/roles/{id}', [RoleController::class, 'update']);
    Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
    Route::post('/roles/{id}/restore', [RoleController::class, 'restore']);
    Route::get('/roles/{id}/audit-trail', [RoleController::class, 'auditTrail']);

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::post('/users/{id}/restore', [UserController::class, 'restore']);
    Route::get('/users/{id}/audit-trail', [RoleController::class, 'auditTrail']);
});