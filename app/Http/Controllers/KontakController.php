<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
   
    public function index()
{
    $kontak = Kontak::first();

    return view('kontak.index', compact('kontak'));
}

    public function create()
    {
        return view('kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'maps' => 'nullable',
        ]);

        Kontak::create($request->all());

        return redirect()->route('kontak.index')
            ->with('success','Data kontak berhasil ditambahkan.');
    }

    public function show(Kontak $kontak)
    {
        //
    }

    public function edit(Kontak $kontak)
    {
        return view('kontak.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'maps' => 'nullable',
        ]);

        $kontak->update($request->all());

        return redirect()->route('kontak.index')
            ->with('success','Data kontak berhasil diubah.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();

        return redirect()->route('kontak.index')
            ->with('success','Data kontak berhasil dihapus.');
    }

   public function halamanPublik()
{
    $kontak = Kontak::first();
    $profil = \App\Models\Profil::first();

    return view('halaman.kontak', compact('kontak', 'profil'));
}
}