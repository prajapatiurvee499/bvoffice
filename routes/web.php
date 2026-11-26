<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SiteContentController;
use App\Http\Middleware\PlatformAdminOnly;
use App\Http\Middleware\SuperAdminOnly;
use Illuminate\Support\Facades\Route;

// Public website
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/features', [PublicController::class, 'features'])->name('features');
Route::get('/solutions', [PublicController::class, 'solutions'])->name('solutions');
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'send'])->name('contact.send')->middleware('throttle:5,1');

// Authentication (registration is invite-only: admins create users)
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('throttle:8,1');

// Application
Route::middleware('auth')->prefix('app')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('search');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');

    Route::get('/payroll/{id}/slip', [PayslipController::class, 'download'])->whereNumber('id')->name('payroll.slip');

    Route::get('/r/{key}/export', [ResourceController::class, 'export'])->name('res.export');
    Route::get('/r/{key}/create', [ResourceController::class, 'create'])->name('res.create');
    Route::get('/r/{key}', [ResourceController::class, 'index'])->name('res.index');
    Route::post('/r/{key}', [ResourceController::class, 'store'])->name('res.store');
    Route::get('/r/{key}/{id}', [ResourceController::class, 'show'])->whereNumber('id')->name('res.show');
    Route::get('/r/{key}/{id}/edit', [ResourceController::class, 'edit'])->whereNumber('id')->name('res.edit');
    Route::put('/r/{key}/{id}', [ResourceController::class, 'update'])->whereNumber('id')->name('res.update');
    Route::delete('/r/{key}/{id}', [ResourceController::class, 'destroy'])->whereNumber('id')->name('res.destroy');

    Route::middleware(SuperAdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
        Route::get('/audit', [AdminController::class, 'audit'])->name('audit');
        Route::get('/roles', [AdminController::class, 'roles'])->name('roles');

        // Platform admin only: company switcher, website enquiries and public website content
        Route::middleware(PlatformAdminOnly::class)->group(function () {
            Route::post('/company', [AdminController::class, 'switchCompany'])->name('company.switch');

            Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
            Route::put('/inquiries/{inquiry}', [AdminController::class, 'inquiryUpdate'])->name('inquiries.update');
            Route::delete('/inquiries/{inquiry}', [AdminController::class, 'inquiryDestroy'])->name('inquiries.destroy');

            // Public website content (stored in the database)
            Route::get('/site', [SiteContentController::class, 'index'])->name('site');
            Route::get('/site/{key}', [SiteContentController::class, 'edit'])->where('key', '[a-z_]+')->name('site.edit');
            Route::put('/site/{key}', [SiteContentController::class, 'update'])->where('key', '[a-z_]+')->name('site.update');
            Route::post('/site/{key}/reset', [SiteContentController::class, 'reset'])->where('key', '[a-z_]+')->name('site.reset');
        });
    });
});
