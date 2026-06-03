<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportBarangController;
use App\Http\Controllers\ExportPeminjamController;
use App\Http\Controllers\ExportPeminjamanController;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('exports/barang.xlsx', [ExportBarangController::class, 'excel'])->name('exports.barang.xlsx');
    Route::get('exports/barang.pdf', [ExportBarangController::class, 'pdf'])->name('exports.barang.pdf');
    Route::get('exports/peminjam.xlsx', [ExportPeminjamController::class, 'excel'])->name('exports.peminjam.xlsx');
    Route::get('exports/peminjam.pdf', [ExportPeminjamController::class, 'pdf'])->name('exports.peminjam.pdf');
    Route::get('exports/peminjaman.xlsx', [ExportPeminjamanController::class, 'excel'])->name('exports.peminjaman.xlsx');
    Route::get('exports/peminjaman.pdf', [ExportPeminjamanController::class, 'pdf'])->name('exports.peminjaman.pdf');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
