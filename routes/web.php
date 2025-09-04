<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\TransaksiKeluarController;

Route::get('/', function () {
    return redirect()->route('login.page');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.page');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'check.user.status'])->group(function () {
    Route::middleware(['permission:view-dashboard'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    Route::middleware(['permission:manage-barang'])->group(function () {
        Route::resource('barang', BarangController::class);
    });

    Route::middleware(['permission:manage-barang-masuk'])->group(function () {
        Route::resource('transaksi-masuk', TransaksiMasukController::class);
    });

    Route::middleware(['permission:manage-barang-keluar'])->group(function () {
        Route::resource('transaksi-keluar', TransaksiKeluarController::class);
    });

    Route::middleware(['permission:view-report'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
    });
    
    Route::middleware(['role:owner'])->group(function () {
        Route::resource('users', UserController::class);
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });
});