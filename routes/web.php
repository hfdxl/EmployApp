<?php

use App\Http\Controllers\Absensi\AbsensiController;
use App\Http\Controllers\Content\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('absensi')->group(function (): void {
    Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('data', [AbsensiController::class, 'list'])->name('absensi.list');
    Route::get('show/{id}', [AbsensiController::class, 'show'])->name('absensi.show');
    Route::post('store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('update/{id}', [AbsensiController::class, 'update'])->name('absensi.update');
    Route::post('destroy/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
});
