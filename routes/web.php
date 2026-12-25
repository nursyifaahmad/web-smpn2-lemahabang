<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\CbtScoreExportController;
use App\Http\Controllers\GuidebookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SsoController;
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

// Single Sign-On (SSO Client terhubung ke Web Administrasi Guru)
Route::prefix('sso')->name('sso.')->group(function () {
    Route::get('/login', [SsoController::class, 'login'])->name('login');
    Route::get('/callback', [SsoController::class, 'callback'])->name('callback');
    Route::get('/to-idp', [SsoController::class, 'toIdp'])->name('to-idp');
    Route::get('/logout', [SsoController::class, 'logout'])->name('logout');
});

// Cetak / Simpan PDF Buku Panduan Portal Guru & Portal Admin
Route::prefix('panduan')->name('guide.')->group(function () {
    Route::get('/guru/cetak', [GuidebookController::class, 'printGuru'])->name('guru.print');
    Route::get('/admin/cetak', [GuidebookController::class, 'printAdmin'])->name('admin.print');
});

// Export Rekapitulasi Nilai CBT (Excel .xlsx & PDF berkop resmi) — Khusus Guru
Route::prefix('guru/cbt-export')->name('guru.cbt-export.')->group(function () {
    Route::get('/excel', [CbtScoreExportController::class, 'excel'])->name('excel');
    Route::get('/pdf', [CbtScoreExportController::class, 'pdf'])->name('pdf');
});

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

// Portal CBT Ujian Siswa (Mobile PWA & Anti-Cheat Engine)
use App\Http\Controllers\CbtController;

Route::prefix('cbt')->name('cbt.')->group(function () {
    Route::get('/', [CbtController::class, 'login'])->name('login');
    Route::post('/login', [CbtController::class, 'authenticate'])
        ->middleware('throttle:30,1')
        ->name('login.post');
    Route::get('/logout', [CbtController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [CbtController::class, 'dashboard'])->name('dashboard');
    Route::post('/exam/{exam}/verify-token', [CbtController::class, 'verifyToken'])->name('verify-token');
    Route::get('/exam/{exam}/room', [CbtController::class, 'room'])->name('room');
    Route::post('/exam/{exam}/save-answer', [CbtController::class, 'saveAnswer'])->name('save-answer');
    Route::post('/exam/{exam}/record-violation', [CbtController::class, 'recordViolation'])->name('record-violation');
    Route::post('/exam/{exam}/unlock', [CbtController::class, 'unlockAttempt'])->name('unlock');
    Route::match(['GET', 'POST'], '/exam/{exam}/finish', [CbtController::class, 'finish'])->name('finish');
    Route::get('/exam/{exam}/result', [CbtController::class, 'result'])->name('result');
});

