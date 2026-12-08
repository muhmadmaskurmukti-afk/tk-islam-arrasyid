<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::all();
        return view('galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/galeri'), $namaGambar);
        }

        
Galeri::create([
    'judul' => $request->judul,
    'gambar' => $namaGambar,
    'id_admin' => auth()->id(),
]);


        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil ditambahkan.');
    }

   public function show($id)
{
    $galeri = Galeri::findOrFail($id);

    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.galeri-detail', compact('galeri', 'profil', 'kontak'));
}

    public function edit(Galeri $galeri)
    {
        return view('galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaGambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {

            if ($galeri->gambar && file_exists(public_path('uploads/galeri/'.$galeri->gambar))) {
                unlink(public_path('uploads/galeri/'.$galeri->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/galeri'), $namaGambar);
        }

        $galeri->update([
            'judul' => $request->judul,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        if ($galeri->gambar && file_exists(public_path('uploads/galeri/'.$galeri->gambar))) {
            unlink(public_path('uploads/galeri/'.$galeri->gambar));
        }

        $galeri->delete();

        return redirect()->route('galeri.index')
            ->with('success', 'Data galeri berhasil dihapus.');
    }
   public function halamanPublik()
{
    $galeris = Galeri::all();
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.galeri', compact('galeris', 'profil', 'kontak'));
}
}