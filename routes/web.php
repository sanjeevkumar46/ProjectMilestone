<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Protected Routes
Route::middleware('auth')->group(function () {

    // General Dashboard
    Route::get('/', function () {
        $user = auth()->user();

        if ($user->role === 'employee') {
            return redirect()->route('employee.dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return app(DashboardController::class)->index();
    })->name('dashboard');

    // Employee Routes
    Route::middleware('employee')->group(function () {

        Route::get('/employee/dashboard', [EmployeeController::class, 'index'])
            ->name('employee.dashboard');

        Route::patch('/employee/milestones/{milestone}/progress',
            [EmployeeController::class, 'updateProgress'])
            ->name('employee.milestones.progress');
    });

    // Admin Routes
    Route::middleware('admin')->group(function () {

        Route::get('/admin/dashboard', [AdminController::class, 'index'])
            ->name('admin.dashboard');

        // User Management
        Route::resource('admin/users', UserController::class)
            ->names('admin.users');

        // Project Management
        Route::resource('projects', ProjectController::class);

        // Milestone Management
        Route::resource('milestones', MilestoneController::class);

        // PDF Report
        Route::get('/reports/projects/pdf', [ReportController::class, 'projectsPdf'])
            ->name('reports.projects.pdf');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});