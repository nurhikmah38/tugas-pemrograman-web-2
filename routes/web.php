<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/dashboard/create', [DashboardController::class, 'create']);

Route::post('/dashboard', [DashboardController::class, 'store']);

Route::get('/dashboard/{id}/edit', [DashboardController::class, 'edit']);

Route::put('/dashboard/{id}', [DashboardController::class, 'update']);

Route::delete('/dashboard/{id}', [DashboardController::class, 'destroy']);

// Category
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/create', [CategoryController::class, 'create']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

// Subcategory
Route::get('/subcategories', [SubcategoryController::class, 'index']);
Route::get('/subcategories/create', [SubcategoryController::class, 'create']);
Route::post('/subcategories', [SubcategoryController::class, 'store']);
Route::get('/subcategories/{id}/edit', [SubcategoryController::class, 'edit']);
Route::put('/subcategories/{id}', [SubcategoryController::class, 'update']);
Route::delete('/subcategories/{id}', [SubcategoryController::class, 'destroy']);
Route::get('/subcategories/{id}', [SubcategoryController::class, 'show']);
