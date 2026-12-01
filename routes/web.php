<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeritaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================
// HALAMAN PENGUNJUNG
// ==========================

Route::get('/', [DashboardController::class, 'index'])->name('home');
// HALAMAN PROFIL UNTUK PENGUNJUNG
Route::view('/sejarah', 'halaman.sejarah')->name('sejarah');

Route::view('/visi-misi', 'halaman.visi-misi')->name('visi-misi');

Route::view('/struktur', 'halaman.struktur')->name('struktur');

Route::get('/guru-pengunjung', [GuruController::class, 'halamanPublik'])
    ->name('halaman.guru');

Route::get('/galeri-pengunjung', [GaleriController::class, 'halamanPublik'])
    ->name('halaman.galeri');

Route::get('/kontak-pengunjung', [KontakController::class, 'halamanPublik'])
    ->name('halaman.kontak');

// ==========================
// HALAMAN ADMIN
// ==========================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('profil', ProfilController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('galeri', GaleriController::class);
    Route::resource('kontak', KontakController::class);
    Route::resource('berita', BeritaController::class)
    ->parameters([
        'berita' => 'berita'
    ]);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';