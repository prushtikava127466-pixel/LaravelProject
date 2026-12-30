<?php

use App\Http\Controllers\CalibrationRecordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminLoginController;

Route::get('/', [CalibrationRecordController::class, 'dashboard'])->name('dashboard');
Route::get('/admin/login', [AdminLoginController::class, 'show'])->name('login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');

Route::middleware('auth')->group(function (): void {
    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    Route::resource('records', CalibrationRecordController::class)->except(['show']);
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/payments', [AdminController::class, 'payments'])->name('admin.payments');
    Route::post('/admin/records/{record}/confirm-payment', [AdminController::class, 'confirmPayment'])->name('admin.payments.confirm');
    Route::get('/admin/receipts/{record}', [AdminController::class, 'receipt'])->name('admin.receipt');
});
