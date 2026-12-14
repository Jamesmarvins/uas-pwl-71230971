<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');

    Route::middleware('peran:admin')->group(function () {
        Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
        Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');
        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
        Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');
    });

    Route::resource('transaksi', TransaksiPeminjamanController::class)->except(['show']);
    Route::patch('/transaksi/{transaksi}/kembalikan', [TransaksiPeminjamanController::class, 'kembalikan'])
        ->name('transaksi.kembalikan');

    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';