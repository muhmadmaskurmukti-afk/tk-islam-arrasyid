<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();

        return view('berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi' => 'required',
            'tanggal' => 'required|date',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/berita'), $namaGambar);
        }

       
Berita::create([
    'judul' => $request->judul,
    'gambar' => $namaGambar,
    'isi' => $request->isi,
    'tanggal' => $request->tanggal,
    'id_admin' => auth()->id(),
]);


        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $berita)
{
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('berita.show', compact('berita', 'profil', 'kontak'));
}

    public function edit(Berita $berita)
    {
        return view('berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi' => 'required',
            'tanggal' => 'required|date',
        ]);

        $namaGambar = $berita->gambar;

        if ($request->hasFile('gambar')) {
            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/berita'), $namaGambar);
        }

        $berita->update([
            'judul' => $request->judul,
            'gambar' => $namaGambar,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}