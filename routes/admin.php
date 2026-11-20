<?php

use App\Http\Controllers\Admin\Absensi\AbsensiApprovalController;
use App\Http\Controllers\Admin\Karyawan\KaryawanController;
use Illuminate\Support\Facades\Route;

// TODO: saat login tersedia, bungkus seluruh route di file ini dengan middleware role:admin.
// Karyawan hanya mendapat beranda + absensi dari routes/web.php.

Route::redirect('/', '/admin/karyawan');

Route::prefix('karyawan')->group(function (): void {
    Route::get('/', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('data', [KaryawanController::class, 'list'])->name('karyawan.list');
    Route::get('export', [KaryawanController::class, 'export'])->name('karyawan.export');
    Route::get('export-csv', [KaryawanController::class, 'exportCsv'])->name('karyawan.exportCsv');
    Route::get('show/{id}', [KaryawanController::class, 'show'])->name('karyawan.show');
    Route::post('store', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::post('foto/{id}', [KaryawanController::class, 'foto'])->name('karyawan.foto');
    Route::post('update/{id}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::post('destroy/{id}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
});

Route::prefix('absensi')->group(function (): void {
    Route::post('approve/{id}', [AbsensiApprovalController::class, 'approve'])->name('absensi.approve');
    Route::post('reject/{id}', [AbsensiApprovalController::class, 'reject'])->name('absensi.reject');
});
