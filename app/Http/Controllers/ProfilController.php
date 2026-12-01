<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    /**
     * Menampilkan semua data profil
     */
    public function index()
    {
        $profils = Profil::all();

        return view('profil.index', compact('profils'));
    }


    /**
     * Form tambah profil
     */
    public function create()
    {
        return view('profil.create');
    }


    /**
     * Menyimpan profil baru
     */
    public function store(Request $request)
    {
        $request->validate([

            'nama_tk' => 'required|max:100',

            'alamat' => 'required',

            'telepon' => 'required|max:20',

            'deskripsi' => 'required',

            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'foto_sekolah' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'nama_kepsek' => 'nullable|max:100',

            'foto_kepsek' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'sambutan' => 'nullable',

        ]);


        /*
        |--------------------------------------------------------------------------
        | UPLOAD LOGO
        |--------------------------------------------------------------------------
        */

        $namaLogo = null;

        if ($request->hasFile('logo')) {

            $file = $request->file('logo');

            $namaLogo =
                time().'_logo.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/logo'),
                $namaLogo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO SEKOLAH
        |--------------------------------------------------------------------------
        */

        $namaFotoSekolah = null;

        if ($request->hasFile('foto_sekolah')) {

            $file = $request->file('foto_sekolah');

            $namaFotoSekolah =
                time().'_sekolah.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/sekolah'),
                $namaFotoSekolah
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UPLOAD FOTO KEPALA SEKOLAH
        |--------------------------------------------------------------------------
        */

        $namaFotoKepsek = null;

        if ($request->hasFile('foto_kepsek')) {

            $file = $request->file('foto_kepsek');

            $namaFotoKepsek =
                time().'_kepsek.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/kepsek'),
                $namaFotoKepsek
            );
        }

        // UPLOAD FOTO STRUKTUR ORGANISASI
if ($request->hasFile('foto_struktur')) {

    $folder = public_path('uploads/struktur');

    if (!file_exists($folder)) {
        mkdir($folder, 0755, true);
    }

    // Hapus foto struktur lama jika ada
    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $fileLama = $folder . '/struktur-organisasi.' . $ext;

        if (file_exists($fileLama)) {
            unlink($fileLama);
        }
    }

    // Simpan foto struktur baru
    $extension = $request->file('foto_struktur')->getClientOriginalExtension();

    $request->file('foto_struktur')->move(
        $folder,
        'struktur-organisasi.' . $extension
    );
}


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA
        |--------------------------------------------------------------------------
        */

        Profil::create([

            'nama_tk' =>
                $request->nama_tk,

            'alamat' =>
                $request->alamat,

            'telepon' =>
                $request->telepon,

            'deskripsi' =>
                $request->deskripsi,

            'logo' =>
                $namaLogo,

            'foto_sekolah' =>
                $namaFotoSekolah,

            'nama_kepsek' =>
                $request->nama_kepsek,

            'foto_kepsek' =>
                $namaFotoKepsek,

            'sambutan' =>
                $request->sambutan,

        ]);


        return redirect()
            ->route('profil.index')
            ->with(
                'success',
                'Data profil berhasil ditambahkan.'
            );
    }


    /**
     * Form edit profil
     */
    public function edit(Profil $profil)
    {
        return view(
            'profil.edit',
            compact('profil')
        );
    }


    /**
     * Update profil
     */
    public function update(
        Request $request,
        Profil $profil
    ) {

        $request->validate([

            'nama_tk' => 'required|max:100',

            'alamat' => 'required',

            'telepon' => 'required|max:20',

            'deskripsi' => 'required',

            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'foto_sekolah' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'nama_kepsek' => 'nullable|max:100',

            'foto_kepsek' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'foto_struktur' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'sambutan' => 'nullable',

        ]);


        /*
        |--------------------------------------------------------------------------
        | LOGO
        |--------------------------------------------------------------------------
        */

        $namaLogo = $profil->logo;

        if ($request->hasFile('logo')) {

            if (
                $profil->logo &&
                file_exists(
                    public_path(
                        'uploads/logo/'.$profil->logo
                    )
                )
            ) {

                unlink(
                    public_path(
                        'uploads/logo/'.$profil->logo
                    )
                );
            }


            $file = $request->file('logo');

            $namaLogo =
                time().'_logo.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/logo'),
                $namaLogo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FOTO SEKOLAH
        |--------------------------------------------------------------------------
        */

        $namaFotoSekolah =
            $profil->foto_sekolah;

        if ($request->hasFile('foto_sekolah')) {

            if (
                $profil->foto_sekolah &&
                file_exists(
                    public_path(
                        'uploads/sekolah/'.$profil->foto_sekolah
                    )
                )
            ) {

                unlink(
                    public_path(
                        'uploads/sekolah/'.$profil->foto_sekolah
                    )
                );
            }


            $file = $request->file('foto_sekolah');

            $namaFotoSekolah =
                time().'_sekolah.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/sekolah'),
                $namaFotoSekolah
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FOTO KEPALA SEKOLAH
        |--------------------------------------------------------------------------
        */

        $namaFotoKepsek =
            $profil->foto_kepsek;

        if ($request->hasFile('foto_kepsek')) {

            if (
                $profil->foto_kepsek &&
                file_exists(
                    public_path(
                        'uploads/kepsek/'.$profil->foto_kepsek
                    )
                )
            ) {

                unlink(
                    public_path(
                        'uploads/kepsek/'.$profil->foto_kepsek
                    )
                );
            }


            $file = $request->file('foto_kepsek');

            $namaFotoKepsek =
                time().'_kepsek.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/kepsek'),
                $namaFotoKepsek
            );
        }

        // UPLOAD FOTO STRUKTUR ORGANISASI
if ($request->hasFile('foto_struktur')) {

    $folder = public_path('uploads/struktur');

    if (!file_exists($folder)) {
        mkdir($folder, 0755, true);
    }

    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $fileLama = $folder . '/struktur-organisasi.' . $ext;

        if (file_exists($fileLama)) {
            unlink($fileLama);
        }
    }

    $extension = $request->file('foto_struktur')->getClientOriginalExtension();

    $request->file('foto_struktur')->move(
        $folder,
        'struktur-organisasi.' . $extension
    );
}


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA
        |--------------------------------------------------------------------------
        */

        $profil->update([

            'nama_tk' =>
                $request->nama_tk,

            'alamat' =>
                $request->alamat,

            'telepon' =>
                $request->telepon,

            'deskripsi' =>
                $request->deskripsi,

            'logo' =>
                $namaLogo,

            'foto_sekolah' =>
                $namaFotoSekolah,

            'nama_kepsek' =>
                $request->nama_kepsek,

            'foto_kepsek' =>
                $namaFotoKepsek,

            'sambutan' =>
                $request->sambutan,

        ]);


        return redirect()
            ->route('profil.index')
            ->with(
                'success',
                'Data profil berhasil diubah.'
            );
    }


    /**
     * Hapus profil
     */
    public function destroy(Profil $profil)
    {

        /*
        |--------------------------------------------------------------------------
        | HAPUS LOGO
        |--------------------------------------------------------------------------
        */

        if (
            $profil->logo &&
            file_exists(
                public_path(
                    'uploads/logo/'.$profil->logo
                )
            )
        ) {

            unlink(
                public_path(
                    'uploads/logo/'.$profil->logo
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO SEKOLAH
        |--------------------------------------------------------------------------
        */

        if (
            $profil->foto_sekolah &&
            file_exists(
                public_path(
                    'uploads/sekolah/'.$profil->foto_sekolah
                )
            )
        ) {

            unlink(
                public_path(
                    'uploads/sekolah/'.$profil->foto_sekolah
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO KEPALA SEKOLAH
        |--------------------------------------------------------------------------
        */

        if (
            $profil->foto_kepsek &&
            file_exists(
                public_path(
                    'uploads/kepsek/'.$profil->foto_kepsek
                )
            )
        ) {

            unlink(
                public_path(
                    'uploads/kepsek/'.$profil->foto_kepsek
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA
        |--------------------------------------------------------------------------
        */

        $profil->delete();


        return redirect()
            ->route('profil.index')
            ->with(
                'success',
                'Data profil berhasil dihapus.'
            );
    }
}