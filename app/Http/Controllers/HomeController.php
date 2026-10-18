<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\Guru;
use App\Models\Galeri;
use App\Models\Kontak;
use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
{
    $profil = Profil::first();
    $gurus = Guru::all();
    $galeri = Galeri::all();
    $kontak = Kontak::first();
    $berita = Berita::latest()->take(3)->get();

    return view('home', compact(
        'profil',
        'gurus',
        'galeris',
        'kontak',
        'beritas'
    ));
}
}