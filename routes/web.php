<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankSoalController;

// Rute Publik Utama
Route::get('/', function () {
    return view('welcome');
});

// Grup Rute Otentikasi Bawaan (Dashboard Umum & Profile)
Route::middleware(array('auth', 'verified'))->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // PERBAIKAN: Menambahkan rute profile bawaan Breeze agar navigasi tidak error
    Route::view('profile', 'profile')->name('profile');
});

/**
 * --------------------------------------------------------------------------
 * Portal Administrasi dan Akademik CBT
 * --------------------------------------------------------------------------
 */

// 1. Portal Admin: Akses khusus role 'admin'
Route::middleware(array('auth', 'role:admin'))
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return '<h1>Portal Administrator</h1><p>Area manajemen konfigurasi sekolah dan tahun ajaran.</p>';
        })->name('dashboard');
    });

// 2. Portal Guru: Manajemen bank soal, pembuatan paket ujian, dan penilaian esai
Route::middleware(array('auth', 'role:admin,guru'))
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return '<h1>Portal Guru/Pendidik</h1><p>Area penyusunan bank soal dan paket evaluasi.</p>';
        })->name('dashboard');

        // DAFTARKAN RESOURCE BANK SOAL DI SINI:
        Route::resource('bank-soal', BankSoalController::class);
    });

// 3. Portal Siswa: Akses khusus role 'siswa'
Route::middleware(array('auth', 'role:siswa'))
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return '<h1>Portal Siswa</h1><p>Area pelaksanaan ujian aktif dan peninjauan nilai.</p>';
        })->name('dashboard');
    });

require __DIR__.'/auth.php';