<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MelaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\ShopAllocationController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ReportController;

// Authentication Routes
Auth::routes();

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Mela Management Routes
Route::resource('melas', MelaController::class);

// User Management Routes
Route::resource('users', UserController::class);

// Stall Management Routes
Route::resource('stalls', StallController::class);

// Shop Allocation Routes
Route::resource('allocations', ShopAllocationController::class);

// Visitor Registration Routes
Route::resource('visitors', VisitorController::class);

// Reports Routes
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');