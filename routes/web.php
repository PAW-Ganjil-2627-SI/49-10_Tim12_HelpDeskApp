<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\IssueCategoryController;
use App\Http\Controllers\PcAssetController;
use App\Http\Controllers\TeknisiController;
use App\Models\IssueCategory;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// ---------- Publik (Form Pengaduan - Individu A) ----------
Route::get('/pengaduan', function () {
    return view('complaint-preview', [
        'categories' => IssueCategory::orderBy('type')->orderBy('name')->get()->groupBy('type'),
        'priorities' => IssueCategory::PRIORITIES,
    ]);
})->name('complaint.preview');

// ---------- Guest Middleware & Rate Limiting ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.process');
});

// ---------- Proteksi Wajib Login (auth) ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Individu B (Chelsea): Dashboard, Teknisi & Keahlian
    Route::get('/dashboard', [TeknisiController::class, 'dashboard'])->name('dashboard');
    Route::get('/teknisi', [TeknisiController::class, 'index'])->name('teknisi');
    Route::post('/teknisi', [TeknisiController::class, 'store'])->name('teknisi.store');
    Route::put('/teknisi/{id}', [TeknisiController::class, 'update'])->name('teknisi.update');
    Route::delete('/teknisi/{id}', [TeknisiController::class, 'destroy'])->name('teknisi.destroy');
    Route::get('/keahlian', [TeknisiController::class, 'skills'])->name('keahlian');
    Route::post('/keahlian', [TeknisiController::class, 'skillStore'])->name('keahlian.store');
    Route::delete('/keahlian/{id}', [TeknisiController::class, 'skillDelete'])->name('keahlian.destroy');

    // Individu A (Ozella): Kategori Masalah IT
    Route::middleware('admin')->group(function () {
        Route::resource('categories', IssueCategoryController::class)
            ->except(['index', 'show']);
    });
    Route::resource('categories', IssueCategoryController::class)
        ->only(['index', 'show']);

    // Individu C (Alam): Knowledge Base / Ekspedisi
    Route::resource('ekspedisi', EkspedisiController::class);

    // Individu D (Athaya): Departemen & Aset PC
    // Didaftarkan SEBELUM {pc_asset} agar /pc-assets/create tidak tertangkap sebagai parameter
    Route::middleware('role:admin')->group(function () {
        Route::get('/pc-assets/create', [PcAssetController::class, 'create'])->name('pc-assets.create');
        Route::post('/pc-assets', [PcAssetController::class, 'store'])->name('pc-assets.store');
        Route::get('/pc-assets/{pc_asset}/edit', [PcAssetController::class, 'edit'])->name('pc-assets.edit');
        Route::match(['put', 'patch'], '/pc-assets/{pc_asset}', [PcAssetController::class, 'update'])->name('pc-assets.update');
        Route::delete('/pc-assets/{pc_asset}', [PcAssetController::class, 'destroy'])->name('pc-assets.destroy');
    });
    Route::middleware('role:admin,user,viewer')->group(function () {
        Route::get('/pc-assets', [PcAssetController::class, 'index'])->name('pc-assets.index');
        Route::get('/pc-assets/{pc_asset}', [PcAssetController::class, 'show'])->name('pc-assets.show');
    });
});