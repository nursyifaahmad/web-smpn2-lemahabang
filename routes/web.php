<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Beranda Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil Sekolah
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/kepala-sekolah', [HomeController::class, 'kepalaSekolah'])->name('kepala-sekolah');
    Route::get('/visi-misi', [HomeController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/guru', [HomeController::class, 'guru'])->name('guru');
    Route::get('/staf-tu', [HomeController::class, 'stafTu'])->name('staf-tu');
});

// Portal Akademik (Materi Ajar & Unduh PDF)
Route::prefix('akademik')->name('akademik.')->group(function () {
    Route::get('/', [AcademicController::class, 'index'])->name('index');
    Route::get('/{slug}', [AcademicController::class, 'show'])->name('show');
    Route::get('/view-pdf/{id}', [AcademicController::class, 'viewPdf'])->name('view-pdf');
    Route::get('/download/{id}', [AcademicController::class, 'download'])->name('download');
});

// Upload Gambar dari TinyMCE Editor
Route::post('/admin/upload-editor-image', [AcademicController::class, 'uploadEditorImage'])
    ->name('admin.upload-editor-image')
    ->middleware(['web', 'auth']);

// SPMB / PPDB
Route::get('/spmb', [HomeController::class, 'spmb'])->name('spmb');

// Berita & Pengumuman
Route::prefix('berita')->name('berita.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{slug}', [PostController::class, 'show'])->name('show');
});

// Kesiswaan & Sarana
Route::get('/fasilitas', [HomeController::class, 'fasilitas'])->name('fasilitas');
Route::get('/ekstrakurikuler', [HomeController::class, 'ekstrakurikuler'])->name('ekstrakurikuler');
Route::get('/prestasi', [HomeController::class, 'prestasi'])->name('prestasi');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
