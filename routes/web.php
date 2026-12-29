<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\PenilaianAHPController;
use App\Http\Controllers\PerhitunganTOPSISController;
use App\Http\Controllers\HasilRekomendasiController;
use App\Http\Controllers\KuesionerController;

// 1. LANDING PAGE (Bisa diakses tanpa login)
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// SEMUA RUTE DI BAWAH INI MEMERLUKAN LOGIN
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

// Tambahkan rute dashboard cerdas di sini
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard'); // Nama rute ini harus 'dashboard' agar error hilang

    // 2. AREA USER
    Route::prefix('user')->group(function () {
        // Dashboard User
        Route::get('/dashboard', function () {
            return view('user.dashboard');
        })->name('user.dashboard');

        // Proses Penilaian AHP
        Route::get('/ahp', [PenilaianAHPController::class, 'index'])->name('user.ahp.index');
        Route::post('/ahp/store', [PenilaianAHPController::class, 'store'])->name('user.ahp.store');

        // Proses TOPSIS
        Route::get('/process', [PerhitunganTOPSISController::class, 'calculate'])->name('user.topsis.process');

        // Hasil & Laporan
        Route::get('/result', [HasilRekomendasiController::class, 'index'])->name('user.result.index');
Route::post('/user/result/download-temp', [HasilRekomendasiController::class, 'cetakLaporanSementata'])->name('user.result.download_temp');
Route::get('/user/result/download/{id}', [HasilRekomendasiController::class, 'cetakLaporan'])->name('user.result.download');
    

        // Kuesioner
        Route::get('/kuesioner', [KuesionerController::class, 'index'])->name('user.kuesioner.index');
        Route::post('/kuesioner/proses', [KuesionerController::class, 'proses'])->name('user.kuesioner.proses');

        Route::get('/history', [HasilRekomendasiController::class, 'indexHistory'])->name('user.history.index');
    Route::get('/history/{id_usaha}', [HasilRekomendasiController::class, 'showHistory'])->name('user.history.show');
    });

    // 3. AREA ADMIN (Hanya bisa diakses jika role = admin)
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [KriteriaController::class, 'adminDashboard'])->name('admin.dashboard');

        // Kelola Kriteria
        Route::get('/criteria', [KriteriaController::class, 'index'])->name('criteria.index');
        Route::post('/criteria/store', [KriteriaController::class, 'store'])->name('criteria.store');
        Route::put('/criteria/update/{id}', [KriteriaController::class, 'update'])->name('criteria.update');
        Route::delete('/criteria/destroy/{id}', [KriteriaController::class, 'destroy'])->name('criteria.destroy');

        // Route khusus untuk mengelola Sub-Kriteria
        Route::put('/sub-criteria/{id}', [KriteriaController::class, 'updateSub'])->name('sub_criteria.update');
        Route::delete('/sub-criteria/{id}', [KriteriaController::class, 'destroySub'])->name('sub_criteria.destroy');

        // Route untuk Matrix AHP Admin
        Route::get('/matrix-ahp', [KriteriaController::class, 'showAHP'])->name('admin.ahp.index');
        Route::post('/matrix-ahp/calculate', [KriteriaController::class, 'calculateAHP'])->name('admin.ahp.calculate');
        Route::get('/matrix-result', [KriteriaController::class, 'showMatrixResult'])->name('admin.ahp.result');

        // Kelola Alternatif
        Route::get('/alternatives', [AlternatifController::class, 'index'])->name('alternative.index');
        Route::post('/alternatives/store', [AlternatifController::class, 'store'])->name('alternative.store');
        Route::get('/alternatives/{id}/edit', [AlternatifController::class, 'edit'])->name('alternative.edit');
        Route::put('/alternatives/{id}', [AlternatifController::class, 'update'])->name('alternative.update');
        Route::delete('/alternatives/destroy/{id}', [AlternatifController::class, 'destroy'])->name('alternative.destroy');

        // TOPSIS Admin
        Route::get('/topsis', [PerhitunganTOPSISController::class, 'index'])->name('admin.topsis.index');
        Route::post('/topsis/store', [PerhitunganTOPSISController::class, 'storePenilaian'])->name('admin.topsis.store');
        Route::get('/topsis/ranking', [PerhitunganTOPSISController::class, 'showRanking'])->name('admin.topsis.ranking');
        Route::post('/topsis/save', [PerhitunganTOPSISController::class, 'simpanHasil'])->name('admin.topsis.save');
        Route::get('/topsis/riwayat', [PerhitunganTOPSISController::class, 'indexRiwayat'])->name('admin.topsis.riwayat');
        Route::get('/topsis/result', [PerhitunganTOPSISController::class, 'showTopsisResult'])->name('admin.topsis.result');
        Route::get('/topsis/calculate', [PerhitunganTOPSISController::class, 'calculate'])->name('admin.topsis.calculate');

        Route::get('/history', [PerhitunganTOPSISController::class, 'indexHistory'])->name('admin.history.index');
    Route::get('/history/{id}', [PerhitunganTOPSISController::class, 'showHistory'])->name('admin.history.show');
    Route::get('/admin/history/download/{id}', [PerhitunganTOPSISController::class, 'downloadPDF'])->name('admin.history.download');
    Route::post('/admin/history/preview-pdf', [PerhitunganTOPSISController::class, 'previewPDF'])->name('admin.history.preview_pdf');

    // Tambahkan ini di web.php
Route::get('/admin/ahp/export-excel', [PenilaianAHPController::class, 'exportExcel'])->name('admin.ahp.export_excel');
Route::get('/admin/topsis/export-excel', [PerhitunganTOPSISController::class, 'exportExcel'])->name('admin.topsis.export_excel');

    });

});