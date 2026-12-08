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
Route::get('/sejarah', function () {
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.sejarah', compact('profil', 'kontak'));
})->name('sejarah');

Route::get('/visi-misi', function () {
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.visi-misi', compact('profil', 'kontak'));
})->name('visi-misi');

Route::get('/struktur', function () {
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.struktur', compact('profil', 'kontak'));
})->name('struktur');

Route::get('/tata-tertib', function () {
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.tata-tertib', compact('profil', 'kontak'));
})->name('tata-tertib');

Route::get('/guru-pengunjung', [GuruController::class, 'halamanPublik'])
    ->name('halaman.guru');

Route::get('/galeri-pengunjung', [GaleriController::class, 'halamanPublik'])
    ->name('halaman.galeri');
    Route::get('/galeri-detail/{id}', [GaleriController::class, 'show'])->name('galeri.show');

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