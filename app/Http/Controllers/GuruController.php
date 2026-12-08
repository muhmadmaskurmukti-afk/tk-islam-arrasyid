<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/guru'), $namaFoto);
        }

        Guru::create([
    'nama' => $request->nama,
    'jabatan' => $request->jabatan,
    'foto' => $namaFoto,
    'id_admin' => auth()->id(),
]);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show(Guru $guru)
    {
        //
    }

    public function edit(Guru $guru)
    {
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'jabatan' => 'required|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = $guru->foto;

        if ($request->hasFile('foto')) {

            if ($guru->foto && file_exists(public_path('uploads/guru/'.$guru->foto))) {
                unlink(public_path('uploads/guru/'.$guru->foto));
            }

            $file = $request->file('foto');
            $namaFoto = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/guru'), $namaFoto);
        }

        $guru->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'foto' => $namaFoto,
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diubah.');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->foto && file_exists(public_path('uploads/guru/'.$guru->foto))) {
            unlink(public_path('uploads/guru/'.$guru->foto));
        }

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
   public function halamanPublik()
{
    $gurus = Guru::all();
    $profil = \App\Models\Profil::first();
    $kontak = \App\Models\Kontak::first();

    return view('halaman.guru', compact('gurus', 'profil', 'kontak'));
}
}