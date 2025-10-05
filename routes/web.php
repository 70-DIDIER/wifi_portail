<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Captive portal
Route::get('/captive', [\App\Http\Controllers\CaptiveController::class, 'landing'])->name('captive.landing');
Route::get('/packages', [\App\Http\Controllers\CaptiveController::class, 'packages'])->name('captive.packages');
Route::post('/pay', [\App\Http\Controllers\PaymentController::class, 'start'])->name('payment.start');
Route::post('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])
    ->name('payment.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
// Callback GET pour la redirection côté client (polling simple)
Route::get('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])
    ->name('payment.callback.get')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Admin minimal dashboard
Route::get('/admin', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
