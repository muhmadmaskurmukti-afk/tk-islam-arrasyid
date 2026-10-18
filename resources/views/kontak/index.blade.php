@extends('layouts.admin')

@section('content')

<style>
    .kontak-header {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .kontak-card {
        border: none;
        border-radius: 18px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .kontak-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    }

    .kontak-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        background: #f8d7da;
    }

    .maps-box {
        overflow: hidden;
        border-radius: 15px;
    }

    .btn-aksi {
        border-radius: 10px;
    }
</style>


{{-- HEADER --}}
<div class="kontak-header">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <h2 class="fw-bold mb-1">
                📞 Data Kontak
            </h2>

            <p class="mb-0">
                Kelola informasi kontak TK Islam Arrasyid.
            </p>

        </div>


        <div>

            @if(isset($kontak))

                <a href="{{ route('kontak.edit', $kontak->id) }}"
                   class="btn btn-light text-danger fw-bold px-4">

                    ✏️ Edit Kontak

                </a>

            @else

                <a href="{{ route('kontak.create') }}"
                   class="btn btn-light text-danger fw-bold px-4">

                    + Tambah Kontak

                </a>

            @endif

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


@if(isset($kontak))


<div class="row g-4">


    {{-- INFORMASI KONTAK --}}
    <div class="col-md-5">

        <div class="card kontak-card shadow-sm">

            <div class="card-body p-4">

                <h4 class="fw-bold mb-4">
                    Informasi Sekolah
                </h4>


                {{-- ALAMAT --}}
                <div class="d-flex align-items-start mb-4">

                    <div class="kontak-icon me-3">
                        📍
                    </div>

                    <div>

                        <small class="text-muted">
                            Alamat
                        </small>

                        <p class="fw-semibold mb-0">
                            {{ $kontak->alamat }}
                        </p>

                    </div>

                </div>


                {{-- TELEPON --}}
                <div class="d-flex align-items-start mb-4">

                    <div class="kontak-icon me-3">
                        📞
                    </div>

                    <div>

                        <small class="text-muted">
                            Telepon
                        </small>

                        <p class="fw-semibold mb-0">
                            {{ $kontak->telepon }}
                        </p>

                    </div>

                </div>


                {{-- EMAIL --}}
                <div class="d-flex align-items-start mb-4">

                    <div class="kontak-icon me-3">
                        ✉️
                    </div>

                    <div>

                        <small class="text-muted">
                            Email
                        </small>

                        <p class="fw-semibold mb-0">
                            {{ $kontak->email }}
                        </p>

                    </div>

                </div>


                {{-- BUTTON EDIT --}}
                <div class="mt-4">

                    <a href="{{ route('kontak.edit', $kontak->id) }}"
                       class="btn btn-warning w-100 btn-aksi">

                        ✏️ Edit Data Kontak

                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- MAPS --}}
    <div class="col-md-7">

        <div class="card kontak-card shadow-sm">

            <div class="card-body p-3">

                <h4 class="fw-bold px-2 pt-2 mb-3">
                    📍 Lokasi Sekolah
                </h4>

                <div class="maps-box">

                    <iframe
                        src="{{ $kontak->maps }}"
                        width="100%"
                        height="380"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy">
                    </iframe>

                </div>

            </div>

        </div>

    </div>

</div>


@else


{{-- BELUM ADA DATA --}}

<div class="card border-0 shadow-sm text-center p-5">

    <div style="font-size:60px;">
        📞
    </div>

    <h4 class="mt-3">
        Belum Ada Data Kontak
    </h4>

    <p class="text-muted">
        Silakan tambahkan informasi kontak sekolah terlebih dahulu.
    </p>

    <div>

        <a href="{{ route('kontak.create') }}"
           class="btn btn-danger px-4">

            + Tambah Kontak

        </a>

    </div>

</div>

@endif

@endsection