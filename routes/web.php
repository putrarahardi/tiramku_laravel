<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductAdminController;
use App\Http\Controllers\RuleAdminController;
use App\Http\Controllers\TransactionAdminController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\ArticleAdminController;
use App\Http\Controllers\BannerAdminController;

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

// Auth Routes
Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('admin.login.post');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('products', ProductAdminController::class);
    Route::resource('rules', RuleAdminController::class);
    Route::resource('transactions', TransactionAdminController::class);
    Route::resource('articles', ArticleAdminController::class);
    Route::resource('banners', BannerAdminController::class);
});
