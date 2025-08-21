<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Controller untuk setiap role
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;

Route::get('/', function () {
    // Jika user sudah login, redirect ke dashboard sesuai role
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role == 'guru') {
            return redirect()->route('guru.dashboard');
        } elseif ($user->role == 'siswa') {
            return redirect()->route('siswa.dashboard');
        }
    }
    // Jika belum login, redirect ke halaman login
    return redirect()->route('login');
});

Auth::routes();

// Redirect setelah login berdasarkan role
Route::get('/home', function() {
    $user = Auth::user();
    if ($user->role == 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role == 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($user->role == 'siswa') {
        return redirect()->route('siswa.dashboard');
    } else {
        return redirect('/login');
    }
})->name('home');


// Grup Rute untuk ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Routes untuk Admin
    Route::resource('siswa', App\Http\Controllers\Admin\SiswaController::class);
    Route::resource('guru', App\Http\Controllers\Admin\GuruController::class);
    Route::resource('mapel', App\Http\Controllers\Admin\MapelController::class);
    Route::resource('nilai', App\Http\Controllers\Admin\NilaiController::class);
});

// Grup Rute untuk GURU
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Routes untuk Nilai (Grade Management)
    Route::resource('nilai', App\Http\Controllers\Guru\NilaiController::class);
    Route::get('nilai/mapel/{mapel_id}', [App\Http\Controllers\Guru\NilaiController::class, 'byMapel'])->name('nilai.by-mapel');
    Route::get('nilai/create/{mapel_id}', [App\Http\Controllers\Guru\NilaiController::class, 'createByMapel'])->name('nilai.create-by-mapel');
});

// Grup Rute untuk SISWA
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    // Rute untuk melihat nilai
});
