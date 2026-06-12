<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\ReimbursementController;
use App\Http\Controllers\Admin\ExtraServicesController;
use App\Http\Controllers\Admin\WatchMenController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Watchmen\MaintenanceIssueController;
use Illuminate\Support\Facades\Route;

/* --- cache clear routes --- */
Route::get('/clear', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return 'Cleared!';
});

/* ------------------------- ADMIN ROUTES ------------------------*/
Route::match(['get', 'post'], '/', [AuthController::class, 'Login'])->name('admin.login');

Route::middleware(['adminAuth'])->prefix('admin')->group(function() {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::match(['get', 'post'], 'profile', [AuthController::class, 'viewProfile'])->name('admin.profile');
    Route::match(['get', 'post'], 'change-password', [AuthController::class, 'changePassword'])->name('admin.change-password');
    Route::post('/check_current_password', [AuthController::class, 'CheckCurrentPassword']);
    Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Property route
    Route::resource('properties', PropertyController::class)->only(['index','create','store']);
    Route::resource('watchmen', WatchMenController::class)->except('destroy');
    Route::get('watchmen/delete/{id}', [WatchMenController::class, 'destroy']);
    Route::post('update-watchmen-status', [WatchMenController::class, 'updateWatchMenStatus']);

    // Guest route
    Route::patch('guest/{id}/check-in-status', [GuestController::class, 'updateCheckInStatus'])->name('guest.update-check-in-status');
    Route::patch('guest/{id}/review-status', [GuestController::class, 'updateReviewStatus'])->name('guest.update-review-status');
    Route::resource('guest', GuestController::class)->except('destroy');
    Route::get('guest/delete/{id}', [GuestController::class, 'destroy']);
    
    // Sales route
    Route::resource('sales', SalesController::class)->except('destroy');
    Route::get('sales/delete/{id}', [SalesController::class, 'destroy']);

    // Maintenance Issue route
    Route::get('maintenance-issue', [MaintenanceIssueController::class, 'index'])->name('admin.maintenance-issue.index');
    Route::patch('maintenance-issue/{id}/status', [MaintenanceIssueController::class, 'updateStatus'])->name('admin.maintenance-issue.update-status');
});

/* ------------------------- WATCHMEN ROUTES ------------------------*/
Route::match(['get', 'post'], '/watchmen', [AuthController::class, 'watchmenLogin'])->name('watchmen.login');

Route::middleware(['watchmenAuth'])->prefix('watchmen')->group(function() {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('watchmen.dashboard');
    Route::get('guest', [GuestController::class, 'index'])->name('watchmen.guest.index');
    Route::patch('guest/{id}/check-in-status', [GuestController::class, 'updateCheckInStatus'])->name('watchmen.guest.update-check-in-status');

    Route::match(['get', 'post'], 'profile', [AuthController::class, 'viewProfile'])->name('watchmen.profile');
    Route::get('logout', [AuthController::class, 'logout'])->name('watchmen.logout');

    Route::resource('maintenance-issue', MaintenanceIssueController::class)->except('destroy');
    Route::get('maintenance-issue/delete/{id}', [MaintenanceIssueController::class, 'destroy'])->name('maintenance-issue.destroy');
});

/* ------------------------- SALES ROUTES ------------------------*/
Route::match(['get', 'post'], '/sales', [AuthController::class, 'salesRepresentativeLogin'])->name('sales.login');

Route::middleware(['salesAuth'])->prefix('sales')->group(function() {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('sales.dashboard');
    Route::get('guest', [GuestController::class, 'index'])->name('sales.guest.index');
    Route::patch('guest/{id}/check-in-status', [GuestController::class, 'updateCheckInStatus'])->name('sales.guest.update-check-in-status');
    Route::patch('guest/{id}/review-status', [GuestController::class, 'updateReviewStatus'])->name('sales.guest.update-review-status');
    Route::match(['get', 'post'], 'profile', [AuthController::class, 'viewProfile'])->name('sales.profile');
    Route::get('logout', [AuthController::class, 'logout'])->name('sales.logout');
});

Route::fallback(function() {
    return view('admin.404');
});
