<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\Admin\ProyekController as AdminProyekController;
use App\Http\Controllers\Admin\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Routes untuk Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    // Dashboard Mahasiswa
    Route::get('/dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('dashboard');

    // Proyek Resource
    Route::resource('proyek', ProyekController::class);
    
    // Submit proyek
    Route::post('/proyek/{proyek}/submit', [ProyekController::class, 'submit'])->name('proyek.submit');
});

// Routes untuk Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Daftar Mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');

    // Proyek Resource
    Route::resource('proyek', AdminProyekController::class);
    
    // Filter by status
    Route::get('/proyek/filter/{status}', [AdminProyekController::class, 'filter'])->name('proyek.filter');
    
    // Approve proyek
    Route::post('/proyek/{proyek}/approve', [AdminProyekController::class, 'approve'])->name('proyek.approve');
    
    // Reject proyek
    Route::post('/proyek/{proyek}/reject', [AdminProyekController::class, 'reject'])->name('proyek.reject');
    
    // Reset proyek ke draft
    Route::post('/proyek/{proyek}/reset', [AdminProyekController::class, 'reset'])->name('proyek.reset');
});

// Routes default Laravel (jangan hapus yang sudah ada)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';