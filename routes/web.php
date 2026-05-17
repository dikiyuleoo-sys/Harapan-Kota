<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirationController;

// Halaman Beranda (Daftar Aspirasi & Form Create)
Route::get('/', [AspirationController::class, 'index'])->name('aspirations.index');

// Halaman Terpopuler
Route::get('/popular', [AspirationController::class, 'popular'])->name('aspirations.popular');

// Proses Simpan Aspirasi Baru (Route yang menyebabkan error)
Route::post('/aspirations', [AspirationController::class, 'store'])->name('aspirations.store');

// Proses Upvote (Dukungan)
Route::post('/aspirations/{aspiration}/upvote', [AspirationController::class, 'upvote'])->name('aspirations.upvote');

// Proses Edit Aspirasi via PIN
Route::put('/aspirations/{aspiration}', [AspirationController::class, 'update'])->name('aspirations.update');

// Proses Hapus Aspirasi via PIN
Route::delete('/aspirations/{aspiration}', [AspirationController::class, 'destroy'])->name('aspirations.destroy');