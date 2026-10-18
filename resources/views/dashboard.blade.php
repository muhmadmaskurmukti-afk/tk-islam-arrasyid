@extends('layouts.admin')

@section('content')

{{-- ============================= --}}
{{-- HEADER DASHBOARD --}}
{{-- ============================= --}}

<div class="mb-4">

    <h2 class="fw-bold mb-1">
        Selamat Datang, {{ Auth::user()->name }} 👋
    </h2>

    <p class="text-muted mb-0">
        Kelola informasi website TK Islam Arrasyid dari sini.
    </p>

</div>


{{-- ============================= --}}
{{-- STATISTIK --}}
{{-- ============================= --}}

<div class="row g-3 mb-4">

    {{-- PROFIL --}}
    <div class="col-xl col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body d-flex align-items-center">

                <div
                    class="rounded-4 d-flex align-items-center justify-content-center me-3"
                    style="
                        width:48px;
                        height:48px;
                        background:#e8f6f0;
                        color:#198754;
                        font-size:22px;
                    ">

                    <i class="bi bi-building"></i>

                </div>

                <div>

                    <small class="text-muted">
                        Profil
                    </small>

                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Profil::count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- GURU --}}
    <div class="col-xl col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body d-flex align-items-center">

                <div
                    class="rounded-4 d-flex align-items-center justify-content-center me-3"
                    style="
                        width:48px;
                        height:48px;
                        background:#e7f0ff;
                        color:#0d6efd;
                        font-size:22px;
                    ">

                    <i class="bi bi-people"></i>

                </div>

                <div>

                    <small class="text-muted">
                        Guru
                    </small>

                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Guru::count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- GALERI --}}
    <div class="col-xl col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body d-flex align-items-center">

                <div
                    class="rounded-4 d-flex align-items-center justify-content-center me-3"
                    style="
                        width:48px;
                        height:48px;
                        background:#fff4d6;
                        color:#ffc107;
                        font-size:22px;
                    ">

                    <i class="bi bi-images"></i>

                </div>

                <div>

                    <small class="text-muted">
                        Galeri
                    </small>

                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Galeri::count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- BERITA --}}
    <div class="col-xl col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body d-flex align-items-center">

                <div
                    class="rounded-4 d-flex align-items-center justify-content-center me-3"
                    style="
                        width:48px;
                        height:48px;
                        background:#fde8eb;
                        color:#dc3545;
                        font-size:22px;
                    ">

                    <i class="bi bi-newspaper"></i>

                </div>

                <div>

                    <small class="text-muted">
                        Berita
                    </small>

                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Berita::count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>


    {{-- KONTAK --}}
    <div class="col-xl col-md-6">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body d-flex align-items-center">

                <div
                    class="rounded-4 d-flex align-items-center justify-content-center me-3"
                    style="
                        width:48px;
                        height:48px;
                        background:#eee8ff;
                        color:#6f42c1;
                        font-size:22px;
                    ">

                    <i class="bi bi-telephone"></i>

                </div>

                <div>

                    <small class="text-muted">
                        Kontak
                    </small>

                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Kontak::count() }}
                    </h3>

                </div>

            </div>

        </div>

    </div>

</div>



{{-- ============================= --}}
{{-- MENU CEPAT --}}
{{-- ============================= --}}

<div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-body p-3">

        <h5 class="fw-bold mb-3">

            <i class="bi bi-lightning-charge-fill text-warning"></i>

            Menu Cepat

        </h5>


        <div class="row g-2">


            {{-- PROFIL --}}

            <div class="col-xl col-md-6">

                <a
                    href="{{ route('profil.index') }}"
                    class="btn btn-success w-100 py-3 rounded-3">

                    <i class="bi bi-building me-1"></i>

                    Kelola Profil

                </a>

            </div>


            {{-- GURU --}}

            <div class="col-xl col-md-6">

                <a
                    href="{{ route('guru.index') }}"
                    class="btn btn-primary w-100 py-3 rounded-3">

                    <i class="bi bi-people me-1"></i>

                    Kelola Guru

                </a>

            </div>


            {{-- GALERI --}}

            <div class="col-xl col-md-6">

                <a
                    href="{{ route('galeri.index') }}"
                    class="btn btn-warning w-100 py-3 rounded-3">

                    <i class="bi bi-images me-1"></i>

                    Kelola Galeri

                </a>

            </div>


            {{-- BERITA --}}

            <div class="col-xl col-md-6">

                <a
                    href="{{ route('berita.index') }}"
                    class="btn btn-danger w-100 py-3 rounded-3">

                    <i class="bi bi-newspaper me-1"></i>

                    Kelola Berita

                </a>

            </div>


            {{-- KONTAK --}}

            <div class="col-xl col-md-6">

                <a
                    href="{{ route('kontak.index') }}"
                    class="btn w-100 py-3 rounded-3 text-white"
                    style="background:#6f42c1;">

                    <i class="bi bi-telephone me-1"></i>

                    Kelola Kontak

                </a>

            </div>


        </div>

    </div>

</div>



{{-- ============================= --}}
{{-- INFORMASI --}}
{{-- ============================= --}}

<div class="row g-3">


    {{-- INFORMASI SISTEM --}}

    <div class="col-md-8">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">

                    <i class="bi bi-info-circle text-success"></i>

                    Informasi Sistem

                </h5>

                <p class="text-muted">

                    Selamat datang di halaman administrator
                    Website TK Islam Arrasyid.

                </p>


                <div class="alert alert-success border-0 mb-0">

                    <i class="bi bi-check-circle me-2"></i>

                    Semua data website dapat dikelola melalui
                    menu sidebar.

                </div>

            </div>

        </div>

    </div>



    {{-- WEBSITE --}}

    <div class="col-md-4">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-body text-center p-4">

                <i
                    class="bi bi-globe2 text-success"
                    style="font-size:42px;">
                </i>


                <h5 class="fw-bold mt-3">

                    Website Sekolah

                </h5>


                <p class="text-muted">

                    Lihat tampilan website publik
                    TK Islam Arrasyid.

                </p>


                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    class="btn btn-success rounded-pill px-4">

                    <i class="bi bi-box-arrow-up-right me-1"></i>

                    Lihat Website

                </a>

            </div>

        </div>

    </div>

</div>


@endsection