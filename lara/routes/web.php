<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', [SiteController::class, 'index'])->name('home');

Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/payment/{booking}', [BookingController::class, 'payment'])->name('payment');
Route::post('/payment/{booking}', [BookingController::class, 'processPayment'])->name('payment.process');
Route::get('/success/{booking}', [BookingController::class, 'success'])->name('success');

// Маршруты для админ-аутентификации
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// Временно убираем middleware для теста
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/skates', [AdminController::class, 'storeSkate'])->name('skates.store');
    Route::put('/skates/{skate}', [AdminController::class, 'updateSkate'])->name('skates.update');
    Route::delete('/skates/{skate}', [AdminController::class, 'destroySkate'])->name('skates.destroy');
});