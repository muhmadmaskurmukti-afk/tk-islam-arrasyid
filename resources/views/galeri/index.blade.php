@extends('layouts.admin')

@section('content')

<style>
    .galeri-header {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .galeri-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: all 0.3s ease;
    }

    .galeri-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .galeri-foto {
        width: 100%;
        height: 230px;
        object-fit: cover;
    }

    .galeri-no-foto {
        height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        font-size: 55px;
        color: #adb5bd;
    }

    .judul-galeri {
        font-weight: 700;
        font-size: 18px;
    }

    .btn-aksi {
        border-radius: 10px;
    }
</style>


{{-- HEADER --}}
<div class="galeri-header">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">
                🖼️ Galeri Kegiatan
            </h2>

            <p class="mb-0">
                Kelola dokumentasi kegiatan TK Islam Arrasyid.
            </p>
        </div>

        <div>

            <a href="{{ route('galeri.create') }}"
               class="btn btn-dark fw-bold px-4">

                + Tambah Galeri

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


{{-- GALERI --}}
<div class="row g-4">

@forelse($galeris as $galeri)

    <div class="col-md-6 col-lg-4">

        <div class="card galeri-card shadow-sm">

            {{-- FOTO --}}
            @if($galeri->gambar)

                <img src="{{ asset('uploads/galeri/'.$galeri->gambar) }}"
                     class="galeri-foto"
                     alt="{{ $galeri->judul }}">

            @else

                <div class="galeri-no-foto">
                    🖼️
                </div>

            @endif


            {{-- INFORMASI --}}
            <div class="card-body">

                <h5 class="judul-galeri mb-3">
                    {{ $galeri->judul }}
                </h5>


                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between">

                    <a href="{{ route('galeri.edit',$galeri->id) }}"
                       class="btn btn-warning btn-sm px-3 btn-aksi">

                        ✏️ Edit

                    </a>


                    <form action="{{ route('galeri.destroy',$galeri->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm px-3 btn-aksi"
                                onclick="return confirm('Yakin ingin menghapus foto galeri ini?')">

                            🗑️ Hapus

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

@empty

    <div class="col-12">

        <div class="card border-0 shadow-sm text-center p-5">

            <div style="font-size:60px;">
                🖼️
            </div>

            <h4 class="mt-3">
                Belum Ada Galeri
            </h4>

            <p class="text-muted">
                Silakan tambahkan foto kegiatan sekolah.
            </p>

            <a href="{{ route('galeri.create') }}"
               class="btn btn-warning">

                + Tambah Galeri

            </a>

        </div>

    </div>

@endforelse

</div>

@endsection