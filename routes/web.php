<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnvelopeController;
use App\Http\Controllers\EnvelopeExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EnvelopeController::class, 'index'])->name('home');
Route::post('/amplop', [EnvelopeController::class, 'store'])->name('envelopes.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/export', EnvelopeExportController::class)->name('envelopes.export');
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});
