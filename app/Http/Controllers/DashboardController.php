<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\Guru;
use App\Models\Galeri;
use App\Models\Kontak;
use App\Models\Berita;

class DashboardController extends Controller
{
    public function publicContact()
{
    $kontak = Kontak::first();

    return view('halaman.contact', compact('kontak'));
}
    public function index()
    {
        $profil = Profil::first();
        $guru = Guru::all();
        $galeri = Galeri::all();
        $kontak = Kontak::first();
        $beritas = Berita::latest()->take(2)->get();
        $jumlahBerita = Berita::count();

        return view('home', compact(
            'profil',
            'guru',
            'galeri',
            'kontak',
            'beritas',
            'jumlahBerita'
        ));
    }
}