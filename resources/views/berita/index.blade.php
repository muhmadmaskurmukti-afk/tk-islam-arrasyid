@extends('layouts.admin')

@section('content')

<style>
    .berita-header {
        background: linear-gradient(135deg, #dc3545, #b02a37);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .berita-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: white;
        height: 100%;
        transition: all 0.3s ease;
    }

    .berita-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .berita-foto {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .berita-no-foto {
        width: 100%;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        color: #adb5bd;
        font-size: 55px;
    }

    .berita-judul {
        font-weight: 700;
        font-size: 19px;
        line-height: 1.4;
    }

    .berita-tanggal {
        font-size: 13px;
        color: #6c757d;
    }

    .btn-aksi {
        border-radius: 10px;
    }
</style>


{{-- HEADER --}}
<div class="berita-header">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">
                📰 Data Berita
            </h2>

            <p class="mb-0">
                Kelola berita dan informasi terbaru TK Islam Arrasyid.
            </p>
        </div>

        <div>

            <a href="{{ route('berita.create') }}"
               class="btn btn-light text-danger fw-bold px-4">

                + Tambah Berita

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


{{-- DATA BERITA --}}
<div class="row g-4">

@forelse($beritas as $berita)

    <div class="col-md-6 col-lg-4">

        <div class="card berita-card shadow-sm">

            {{-- GAMBAR --}}
            @if($berita->gambar)

                <img src="{{ asset('uploads/berita/'.$berita->gambar) }}"
                     class="berita-foto"
                     alt="{{ $berita->judul }}">

            @else

                <div class="berita-no-foto">
                    📰
                </div>

            @endif


            {{-- ISI --}}
            <div class="card-body d-flex flex-column">

                <div class="berita-tanggal mb-2">

                    📅
                    {{ date('d F Y', strtotime($berita->tanggal)) }}

                </div>


                <h5 class="berita-judul mb-3">

                    {{ $berita->judul }}

                </h5>


                <p class="text-muted">

                    {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 120) }}

                </p>


                {{-- TOMBOL --}}
                <div class="d-flex justify-content-between mt-auto pt-3">

                    <a href="{{ route('berita.show', $berita->id) }}"
                       class="btn btn-success btn-sm px-3 btn-aksi">

                        👁️ Lihat

                    </a>


                    <a href="{{ route('berita.edit', $berita->id) }}"
                       class="btn btn-warning btn-sm px-3 btn-aksi">

                        ✏️ Edit

                    </a>


                    <form action="{{ route('berita.destroy', $berita->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm px-3 btn-aksi"
                                onclick="return confirm('Yakin ingin menghapus berita ini?')">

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
                📰
            </div>

            <h4 class="mt-3">
                Belum Ada Berita
            </h4>

            <p class="text-muted">
                Silakan tambahkan berita atau informasi terbaru.
            </p>

            <a href="{{ route('berita.create') }}"
               class="btn btn-danger">

                + Tambah Berita

            </a>

        </div>

    </div>

@endforelse

</div>

@endsection