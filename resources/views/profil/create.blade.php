@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            Tambah Profil Sekolah
        </h2>

        <p class="text-muted mb-0">
            Tambahkan informasi TK Islam Arrasyid.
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
            action="{{ route('profil.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf


            {{-- NAMA TK --}}

            <div class="mb-3">

                <label class="form-label fw-bold">
                    Nama TK
                </label>

                <input
                    type="text"
                    name="nama_tk"
                    class="form-control"
                    value="{{ old('nama_tk') }}"
                    placeholder="Contoh: TK Islam Arrasyid"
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
                    required>{{ old('alamat') }}</textarea>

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
                    value="{{ old('telepon') }}"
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
                    required>{{ old('deskripsi') }}</textarea>

            </div>


            <hr class="my-4">


            {{-- LOGO --}}

            <div class="mb-4">

                <label class="form-label fw-bold">
                    Logo Sekolah
                </label>

                <input
                    type="file"
                    name="logo"
                    class="form-control"
                    accept="image/jpeg,image/png">

                <small class="text-muted">
                    Format JPG, JPEG, PNG. Maksimal 2 MB.
                </small>

            </div>


            {{-- FOTO SEKOLAH --}}

            <div class="mb-4">

                <label class="form-label fw-bold">

                    <i class="bi bi-image text-success me-1"></i>

                    Foto Sekolah

                </label>

                <input
                    type="file"
                    name="foto_sekolah"
                    class="form-control"
                    accept="image/jpeg,image/png">

                <small class="text-muted">
                    Foto yang akan ditampilkan pada bagian
                    Profil Sekolah di halaman Home.
                    Format JPG, JPEG, PNG. Maksimal 2 MB.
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
                    value="{{ old('nama_kepsek') }}"
                    placeholder="Nama Kepala Sekolah">

            </div>


            {{-- FOTO KEPALA SEKOLAH --}}

            <div class="mb-4">

                <label class="form-label fw-bold">

                    <i class="bi bi-person-badge text-success me-1"></i>

                    Foto Kepala Sekolah

                </label>

                <input
                    type="file"
                    name="foto_kepsek"
                    class="form-control"
                    accept="image/jpeg,image/png">

                <small class="text-muted">
                    Format JPG, JPEG, PNG. Maksimal 2 MB.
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
                    placeholder="Tuliskan sambutan Kepala Sekolah...">{{ old('sambutan') }}</textarea>

            </div>


            {{-- BUTTON --}}

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-success px-4 rounded-pill">

                    <i class="bi bi-save me-1"></i>

                    Simpan Profil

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