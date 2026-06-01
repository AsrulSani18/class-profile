<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicController::class, 'beranda'])->name('public.beranda');
Route::get('/mahasiswa', [PublicController::class, 'mahasiswa'])->name('public.mahasiswa');
Route::get('/organisasi', [PublicController::class, 'organisasi'])->name('public.organisasi');
Route::get('/jadwal', [PublicController::class, 'jadwal'])->name('public.jadwal');
Route::get('/tugas', [PublicController::class, 'tugas'])->name('public.tugas');
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('public.pengumuman');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');

// Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('organisasi', OrganisasiController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('tugas', TugasController::class);
    Route::resource('pengumuman', PengumumanController::class);
    Route::resource('galeri', GaleriController::class);
});

// Profile Routes (from Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
