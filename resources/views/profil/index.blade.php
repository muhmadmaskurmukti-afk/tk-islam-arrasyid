@extends('layouts.admin')

@section('content')

<style>
    .profil-header {
        background: linear-gradient(135deg, #198754, #0f6b45);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .profil-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: white;
    }

    .profil-logo {
        width: 150px;
        height: 150px;
        object-fit: contain;
        border-radius: 20px;
        background: #f8f9fa;
        padding: 10px;
    }

    .info-box {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        height: 100%;
    }

    .info-title {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 600;
        color: #212529;
    }

    .kepsek-foto {
        width: 170px;
        height: 200px;
        object-fit: cover;
        border-radius: 15px;
    }

    .btn-aksi {
        border-radius: 10px;
    }
</style>


{{-- HEADER --}}
<div class="profil-header">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <h2 class="fw-bold mb-1">
                🏫 Profil Sekolah
            </h2>

            <p class="mb-0">
                Kelola informasi profil TK Islam Arrasyid.
            </p>

        </div>

        <div>

            <a href="{{ route('profil.create') }}"
               class="btn btn-light text-success fw-bold px-4">

                + Tambah Profil

            </a>

        </div>

    </div>

</div>


{{-- PESAN SUKSES --}}
@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show shadow-sm">

        ✅ {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif


{{-- DATA PROFIL --}}
@forelse($profils as $profil)

<div class="card profil-card shadow-sm mb-4">

    <div class="card-body p-4">

        <div class="row align-items-center">


            {{-- LOGO --}}
            <div class="col-md-3 text-center mb-4 mb-md-0">

                @if($profil->logo)

                    <img src="{{ asset('uploads/logo/'.$profil->logo) }}"
                         class="profil-logo shadow-sm"
                         alt="Logo TK">

                @else

                    <div class="profil-logo mx-auto d-flex align-items-center justify-content-center">
                        🏫
                    </div>

                @endif

                <h5 class="fw-bold mt-3">
                    {{ $profil->nama_tk }}
                </h5>

                <span class="badge bg-success">
                    Profil Sekolah
                </span>

            </div>


            {{-- INFORMASI --}}
            <div class="col-md-9">

                <div class="row g-3">


                    {{-- NAMA --}}
                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-title">
                                Nama Sekolah
                            </div>

                            <div class="info-value">
                                {{ $profil->nama_tk }}
                            </div>

                        </div>

                    </div>


                    {{-- TELEPON --}}
                    <div class="col-md-6">

                        <div class="info-box">

                            <div class="info-title">
                                Telepon
                            </div>

                            <div class="info-value">
                                {{ $profil->telepon }}
                            </div>

                        </div>

                    </div>


                    {{-- ALAMAT --}}
                    <div class="col-12">

                        <div class="info-box">

                            <div class="info-title">
                                Alamat
                            </div>

                            <div class="info-value">
                                {{ $profil->alamat }}
                            </div>

                        </div>

                    </div>


                    {{-- DESKRIPSI --}}
                    <div class="col-12">

                        <div class="info-box">

                            <div class="info-title">
                                Deskripsi Sekolah
                            </div>

                            <div class="info-value">

                                {{ $profil->deskripsi }}

                            </div>

                        </div>

                    </div>


                    {{-- KEPALA SEKOLAH --}}
                    <div class="col-12">

                        <div class="info-box">

                            <div class="row align-items-center">

                                <div class="col-md-3 text-center">

                                    @if($profil->foto_kepsek)

                                        <img src="{{ asset('uploads/kepsek/'.$profil->foto_kepsek) }}"
                                             class="kepsek-foto"
                                             alt="Foto Kepala Sekolah">

                                    @else

                                        <div class="text-muted">
                                            👤<br>
                                            Belum ada foto
                                        </div>

                                    @endif

                                </div>

                                <div class="col-md-9">

                                    <div class="info-title">
                                        Kepala Sekolah
                                    </div>

                                    <h4 class="fw-bold text-success">
                                        {{ $profil->nama_kepsek ?? 'Belum diisi' }}
                                    </h4>

                                    <p class="mb-0">

                                        {{ $profil->sambutan ?? 'Belum ada sambutan kepala sekolah.' }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                </div>


                {{-- TOMBOL --}}
                <div class="mt-4">

                    <a href="{{ route('profil.edit',$profil->id) }}"
                       class="btn btn-warning px-4 btn-aksi">

                        ✏️ Edit Profil

                    </a>


                    <form action="{{ route('profil.destroy',$profil->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger px-4 btn-aksi"
                                onclick="return confirm('Yakin ingin menghapus profil ini?')">

                            🗑️ Hapus

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@empty


{{-- BELUM ADA PROFIL --}}

<div class="card border-0 shadow-sm text-center p-5">

    <div style="font-size:60px;">
        🏫
    </div>

    <h4 class="mt-3">
        Belum Ada Profil Sekolah
    </h4>

    <p class="text-muted">
        Silakan tambahkan profil TK Islam Arrasyid.
    </p>

    <a href="{{ route('profil.create') }}"
       class="btn btn-success px-4">

        + Tambah Profil

    </a>

</div>

@endforelse

@endsection