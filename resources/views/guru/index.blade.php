@extends('layouts.admin')

@section('content')

<style>
    .guru-header {
        background: linear-gradient(135deg, #198754, #0f6b45);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .guru-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        background: white;
    }

    .guru-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    }

    .guru-foto {
        width: 100%;
        height: 280px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .guru-no-foto {
        width: 100%;
        height: 280px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #6c757d;
        font-size: 50px;
    }

    .guru-card .card-body {
        padding: 20px;
    }

    .jabatan {
        display: inline-block;
        background: #d1e7dd;
        color: #146c43;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-edit {
        border-radius: 10px;
    }

    .btn-hapus {
        border-radius: 10px;
    }
</style>


{{-- HEADER --}}
<div class="guru-header">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">
                👨‍🏫 Data Guru
            </h2>

            <p class="mb-0">
                Kelola data tenaga pendidik TK Islam Arrasyid.
            </p>
        </div>

        <div>
            <a href="{{ route('guru.create') }}"
               class="btn btn-light text-success fw-bold px-4">

                + Tambah Guru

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


{{-- DATA GURU --}}
<div class="row g-4">

@forelse($gurus as $guru)

    <div class="col-md-6 col-lg-4">

        <div class="card guru-card shadow-sm">

            {{-- FOTO --}}
            @if($guru->foto)

                <img src="{{ asset('uploads/guru/'.$guru->foto) }}"
                     class="guru-foto"
                     alt="{{ $guru->nama }}">

            @else

                <div class="guru-no-foto">
                    👤
                </div>

            @endif


            {{-- INFORMASI --}}
            <div class="card-body text-center">

                <h4 class="fw-bold mb-2">
                    {{ $guru->nama }}
                </h4>

                <span class="jabatan">
                    {{ ucfirst($guru->jabatan) }}
                </span>


                {{-- TOMBOL --}}
                <div class="d-flex justify-content-center gap-2 mt-4">

                    <a href="{{ route('guru.edit',$guru->id) }}"
                       class="btn btn-warning btn-sm px-3 btn-edit">

                        ✏️ Edit

                    </a>


                    <form action="{{ route('guru.destroy',$guru->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm px-3 btn-hapus"
                                onclick="return confirm('Yakin ingin menghapus data guru ini?')">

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
                👨‍🏫
            </div>

            <h4 class="mt-3">
                Belum Ada Data Guru
            </h4>

            <p class="text-muted">
                Silakan tambahkan data guru terlebih dahulu.
            </p>

            <div>

                <a href="{{ route('guru.create') }}"
                   class="btn btn-success">

                    + Tambah Guru

                </a>

            </div>

        </div>

    </div>

@endforelse

</div>

@endsection