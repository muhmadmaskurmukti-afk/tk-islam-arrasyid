@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Edit Profil Sekolah
        </h2>

        <p class="text-muted mb-0">
            Perbarui informasi TK Islam Arrasyid.
        </p>

    </div>

    <a
        href="{{ route('profil.index') }}"
        class="btn btn-secondary rounded-pill px-4">

        <i class="bi bi-arrow-left me-1"></i>

        Kembali

    </a>

</div>


@if($errors->any())

<div class="alert alert-danger rounded-3">

    <strong>
        Terjadi kesalahan:
    </strong>

    <ul class="mb-0 mt-2">

        @foreach($errors->all() as $error)

            <li>
                {{ $error }}
            </li>

        @endforeach

    </ul>

</div>

@endif


<div class="card border-0 shadow-sm rounded-4">

    <div class="card-body p-4">

        <form
            action="{{ route('profil.update', $profil->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')


            {{-- NAMA TK --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Nama TK
                </label>

                <input
                    type="text"
                    name="nama_tk"
                    class="form-control"
                    value="{{ old('nama_tk', $profil->nama_tk) }}"
                    required>

            </div>


            {{-- ALAMAT --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    required>{{ old('alamat', $profil->alamat) }}</textarea>

            </div>


            {{-- TELEPON --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Telepon
                </label>

                <input
                    type="text"
                    name="telepon"
                    class="form-control"
                    value="{{ old('telepon', $profil->telepon) }}"
                    required>

            </div>


            {{-- DESKRIPSI --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Deskripsi Sekolah
                </label>

                <textarea
                    name="deskripsi"
                    class="form-control"
                    rows="5"
                    required>{{ old('deskripsi', $profil->deskripsi) }}</textarea>

            </div>


            <hr class="my-4">


            {{-- LOGO --}}

            <div class="mb-4">

                <label class="form-label fw-bold">
                    Logo Sekolah
                </label>


                @if($profil->logo)

                    <div class="mb-3">

                        <img
                            src="{{ asset('uploads/logo/'.$profil->logo) }}"
                            width="100"
                            height="100"
                            class="rounded-3 shadow-sm"
                            style="object-fit:contain;background:white;">

                    </div>

                @endif


                <input
                    type="file"
                    name="logo"
                    class="form-control"
                    accept="image/jpeg,image/png">

                <small class="text-muted">
                    Pilih file baru jika ingin mengganti logo.
                </small>

            </div>


            {{-- FOTO SEKOLAH --}}

            <div class="mb-4">

                <label class="form-label fw-bold">

                    <i class="bi bi-image text-success me-1"></i>

                    Foto Sekolah

                </label>


                @if($profil->foto_sekolah)

                    <div class="mb-3">

                        <img
                            src="{{ asset('uploads/sekolah/'.$profil->foto_sekolah) }}"
                            width="300"
                            height="180"
                            class="rounded-4 shadow-sm"
                            style="object-fit:cover;">

                    </div>

                @else

                    <div class="alert alert-light border">

                        <i class="bi bi-image me-2"></i>

                        Belum ada foto sekolah.

                    </div>

                @endif


                <input
                    type="file"
                    name="foto_sekolah"
                    class="form-control"
                    accept="image/jpeg,image/png">

                <small class="text-muted">
                    Foto ini akan ditampilkan pada bagian
                    Profil Sekolah di halaman Home.
                </small>

            </div>


            {{-- NAMA KEPALA SEKOLAH --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Nama Kepala Sekolah
                </label>

                <input
                    type="text"
                    name="nama_kepsek"
                    class="form-control"
                    value="{{ old('nama_kepsek', $profil->nama_kepsek) }}">

            </div>


            {{-- FOTO KEPALA SEKOLAH --}}

            <div class="mb-4">

                <label class="form-label fw-bold">

                    <i class="bi bi-person-badge text-success me-1"></i>

                    Foto Kepala Sekolah

                </label>


                @if($profil->foto_kepsek)

                    <div class="mb-3">

                        <img
                            src="{{ asset('uploads/kepsek/'.$profil->foto_kepsek) }}"
                            width="180"
                            height="220"
                            class="rounded-4 shadow-sm"
                            style="object-fit:cover;">

                    </div>

                @endif


                <input
                    type="file"
                    name="foto_kepsek"
                    class="form-control"
                    accept="image/jpeg,image/png">

            </div>


{{-- FOTO STRUKTUR ORGANISASI --}}

<div class="mb-4">

    <label class="form-label fw-bold">
        <i class="bi bi-diagram-3 text-success me-1"></i>
        Foto Struktur Organisasi
    </label>

    @if(file_exists(public_path('uploads/struktur/struktur-organisasi.jpg')))

        <div class="mb-3">
            <img
                src="{{ asset('uploads/struktur/struktur-organisasi.jpg') }}"
                width="400"
                class="rounded-4 shadow-sm"
                style="object-fit:contain;">
        </div>

    @endif

    <input
        type="file"
        name="foto_struktur"
        class="form-control"
        accept="image/jpeg,image/png">

    <small class="text-muted">
        Upload foto struktur organisasi sekolah.
    </small>

</div>



            {{-- SAMBUTAN --}}

            <div class="mb-4">

                <label class="form-label fw-bold">
                    Sambutan Kepala Sekolah
                </label>

                <textarea
                    name="sambutan"
                    class="form-control"
                    rows="8"
                    placeholder="Tuliskan sambutan Kepala Sekolah...">{{ old('sambutan', $profil->sambutan) }}</textarea>

            </div>


            {{-- BUTTON --}}

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success px-4 rounded-pill">

                    <i class="bi bi-save me-1"></i>

                    Simpan Perubahan

                </button>


                <a
                    href="{{ route('profil.index') }}"
                    class="btn btn-light px-4 rounded-pill">

                    Batal

                </a>

            </div>


        </form>

    </div>

</div>

@endsection