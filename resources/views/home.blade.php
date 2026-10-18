@extends('layouts.web')

@php
use Illuminate\Support\Str;
@endphp

@section('content')


{{-- ===================================================== --}}
{{-- HERO / BANNER --}}
{{-- ===================================================== --}}

<section class="hero-banner">

    <div class="hero-overlay"></div>

    <div class="container hero-content">

        <div class="row align-items-center">

            {{-- TEKS HERO --}}
            <div class="col-md-7">

                <span class="badge bg-warning text-dark px-3 py-2 mb-3 rounded-pill">
                    🌟 Selamat Datang
                </span>

                <h1 class="display-3 fw-bold text-white">
                    {{ $profil->nama_tk ?? 'TK Islam Arrasyid' }}
                </h1>

                <p class="lead text-white mt-3">
                    {{ $profil->deskripsi ?? 'Membentuk generasi islami, cerdas, kreatif, dan berakhlak mulia.' }}
                </p>

                <div class="mt-4">

                    <a href="#profil"
                       class="btn btn-warning btn-lg px-4 rounded-pill me-2">
                        Lihat Profil
                    </a>

                    <a href="#kontak"
                       class="btn btn-outline-light btn-lg px-4 rounded-pill">
                        Hubungi Kami
                    </a>

                </div>

            </div>


            {{-- LOGO --}}
            <div class="col-md-5 text-center mt-5 mt-md-0">

                @if(isset($profil) && $profil->logo)

                    <img src="{{ asset('uploads/logo/'.$profil->logo) }}"
                         class="hero-logo"
                         alt="Logo TK Islam Arrasyid">

                @else

                    <div class="hero-school-icon">
                        🏫
                    </div>

                @endif

            </div>

        </div>

    </div>

</section>
{{-- ============================= --}}
{{-- PROFIL SEKOLAH --}}
{{-- ============================= --}}

<section id="profil" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Tentang Kami
            </span>

            <h2 class="fw-bold text-success mt-3">
                Profil Sekolah
            </h2>

            <p class="text-muted">
                Mengenal lebih dekat TK Islam Arrasyid
            </p>

        </div>


        @if($profil)

        <div class="row align-items-center g-5">


            {{-- FOTO SEKOLAH --}}

            <div class="col-md-6">

                @if($profil->foto_sekolah)

                    <img
                        src="{{ asset('uploads/sekolah/'.$profil->foto_sekolah) }}"
                        class="img-fluid rounded-4 shadow"
                        style="
                            width:100%;
                            height:360px;
                            object-fit:cover;
                        "
                        alt="Foto {{ $profil->nama_tk }}">

                @else

                    <div
                        class="bg-light rounded-4 shadow d-flex align-items-center justify-content-center"
                        style="height:360px;">

                        <div class="text-center text-muted">

                            <i
                                class="bi bi-image"
                                style="font-size:60px;">
                            </i>

                            <p class="mt-2 mb-0">
                                Foto sekolah belum tersedia
                            </p>

                        </div>

                    </div>

                @endif

            </div>


            {{-- TEKS PROFIL --}}

            <div class="col-md-6">

                <h2 class="fw-bold text-success mb-3">

                    {{ $profil->nama_tk }}

                </h2>


                <p
                    class="text-muted"
                    style="
                        line-height:1.9;
                        text-align:justify;
                        font-size:17px;
                    ">

                    {{ $profil->deskripsi }}

                </p>


                <div class="mt-4">

                    <span
                        class="badge bg-success-subtle text-success px-3 py-2">

                        <i class="bi bi-mortarboard-fill me-1"></i>

                        Pendidikan Anak Usia Dini

                    </span>

                </div>

            </div>


        </div>

        @else

            <div class="alert alert-warning text-center">

                Data profil sekolah belum tersedia.

            </div>

        @endif

    </div>

</section>

{{-- ===================================================== --}}
{{-- SAMBUTAN KEPALA SEKOLAH --}}
{{-- ===================================================== --}}

@if($profil)

<section id="profil" class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Tentang Kami
            </span>

            <h2 class="fw-bold text-success mt-3">
                Sambutan Kepala Sekolah
            </h2>

            <p class="text-muted">
                Sambutan Kepala TK Islam Arrasyid
            </p>

        </div>


        <div class="row align-items-center">

            {{-- FOTO KEPALA SEKOLAH --}}
            <div class="col-md-4 text-center mb-4 mb-md-0">

                @if($profil->foto_kepsek)

                    <img src="{{ asset('uploads/kepsek/'.$profil->foto_kepsek) }}"
                         class="kepsek-img img-fluid"
                         alt="Kepala Sekolah">

                @else

                    <div class="alert alert-warning">
                        Foto Kepala Sekolah belum tersedia.
                    </div>

                @endif


                <h4 class="fw-bold mt-3 mb-1">
                    {{ $profil->nama_kepsek ?? 'Kepala Sekolah' }}
                </h4>

                <p class="text-muted">
                    Kepala TK Islam Arrasyid
                </p>

            </div>


            {{-- SAMBUTAN --}}
            <div class="col-md-8">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="quote-icon mb-3">
                            ❝
                        </div>

                        <h4 class="fw-bold text-success mb-4">
                            Assalamu'alaikum Warahmatullahi Wabarakatuh
                        </h4>

                        <div class="sambutan-text">

                            {!! nl2br(e($profil->sambutan)) !!}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endif



{{-- ===================================================== --}}
{{-- VISI & MISI --}}
{{-- ===================================================== --}}

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Profil Sekolah
            </span>

            <h2 class="fw-bold text-success mt-3">
                Visi & Misi
            </h2>

            <p class="text-muted">
                Komitmen kami dalam memberikan pendidikan terbaik.
            </p>

        </div>


        <div class="row">

            {{-- VISI --}}
            <div class="col-md-6 mb-4">

                <div class="info-card h-100">

                    <div class="icon-box bg-success">
                        🎯
                    </div>

                    <h4 class="fw-bold text-success mt-3">
                        Visi
                    </h4>

                    <p class="text-muted">
                        Menjadi lembaga pendidikan anak usia dini yang
                        islami, berkualitas, kreatif, mandiri,
                        dan berakhlak mulia.
                    </p>

                </div>

            </div>


            {{-- MISI --}}
            <div class="col-md-6 mb-4">

                <div class="info-card h-100">

                    <div class="icon-box bg-warning">
                        ⭐
                    </div>

                    <h4 class="fw-bold text-success mt-3">
                        Misi
                    </h4>

                    <ul class="text-muted">

                        <li>
                            Menanamkan nilai-nilai Islam sejak usia dini.
                        </li>

                        <li>
                            Mengembangkan kreativitas dan potensi anak.
                        </li>

                        <li>
                            Membentuk karakter disiplin, mandiri,
                            dan bertanggung jawab.
                        </li>

                        <li>
                            Menciptakan lingkungan belajar yang aman,
                            nyaman, dan menyenangkan.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- ===================================================== --}}
{{-- GURU --}}
{{-- ===================================================== --}}

<section id="guru" class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Tenaga Pendidik
            </span>

            <h2 class="fw-bold text-success mt-3">
                Guru Kami
            </h2>

            <p class="text-muted">
                Tenaga pendidik yang profesional, ramah, dan berpengalaman.
            </p>

        </div>


        <div class="row">

            @forelse($guru as $item)

                <div class="col-md-4 col-lg-3 mb-4">

                    <div class="card teacher-card border-0 shadow-sm rounded-4 h-100">

                        <img src="{{ asset('uploads/guru/'.$item->foto) }}"
                             class="card-img-top teacher-img"
                             alt="{{ $item->nama }}">

                        <div class="card-body text-center">

                            <h5 class="fw-bold">
                                {{ $item->nama }}
                            </h5>

                            <span class="badge bg-success px-3 py-2">
                                {{ ucfirst($item->jabatan) }}
                            </span>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning text-center">
                        Belum ada data guru.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- ===================================================== --}}
{{-- GALERI --}}
{{-- ===================================================== --}}

<section id="galeri" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Dokumentasi
            </span>

            <h2 class="fw-bold text-success mt-3">
                Galeri Kegiatan
            </h2>

            <p class="text-muted">
                Dokumentasi berbagai kegiatan TK Islam Arrasyid.
            </p>

        </div>


        <div class="row">

            @forelse($galeri as $item)

                <div class="col-md-4 mb-4">

                    <div class="card gallery-card border-0 shadow-sm rounded-4 overflow-hidden">

                        <img src="{{ asset('uploads/galeri/'.$item->gambar) }}"
                             class="gallery-img"
                             alt="{{ $item->judul }}">

                        <div class="card-body text-center">

                            <h5 class="fw-bold mb-0">
                                {{ $item->judul }}
                            </h5>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning text-center">
                        Belum ada foto galeri.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- ===================================================== --}}
{{-- BERITA --}}
{{-- ===================================================== --}}

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Informasi
            </span>

            <h2 class="fw-bold text-success mt-3">
                Berita Terbaru
            </h2>

            <p class="text-muted">
                Informasi dan kegiatan terbaru TK Islam Arrasyid.
            </p>

        </div>


        <div class="row">

            @forelse($beritas as $berita)

                <div class="col-md-4 mb-4">

                    <div class="card news-card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                        @if($berita->gambar)

                            <img src="{{ asset('uploads/berita/'.$berita->gambar) }}"
                                 class="news-img"
                                 alt="{{ $berita->judul }}">

                        @endif


                        <div class="card-body p-4">

                            <small class="text-success fw-bold">

                                {{ date('d F Y', strtotime($berita->tanggal)) }}

                            </small>

                            <h5 class="fw-bold mt-2">

                                {{ $berita->judul }}

                            </h5>

                            <p class="text-muted">

                                {{ Str::limit(strip_tags($berita->isi),120) }}

                            </p>


                            <a href="{{ route('berita.show', $berita->id) }}"
                               class="btn btn-success btn-sm rounded-pill px-3">

                                Baca Selengkapnya →

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-warning text-center">
                        Belum ada berita.
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- ===================================================== --}}
{{-- KONTAK --}}
{{-- ===================================================== --}}

<section id="kontak" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="badge bg-success px-3 py-2 rounded-pill">
                Hubungi Kami
            </span>

            <h2 class="fw-bold text-success mt-3">
                Kontak Sekolah
            </h2>

            <p class="text-muted">
                Silakan menghubungi kami untuk informasi lebih lanjut.
            </p>

        </div>


        @if($kontak)

            <div class="row">

                {{-- INFORMASI KONTAK --}}
                <div class="col-md-5 mb-4">

                    <div class="card contact-card border-0 shadow-sm rounded-4 h-100">

                        <div class="card-body p-4">

                            <h4 class="fw-bold text-success mb-4">
                                Informasi Sekolah
                            </h4>


                            <div class="contact-item">

                                <strong>📍 Alamat</strong>

                                <p class="text-muted mt-1">
                                    {{ $kontak->alamat }}
                                </p>

                            </div>


                            <div class="contact-item">

                                <strong>📞 Telepon</strong>

                                <p class="text-muted mt-1">
                                    {{ $kontak->telepon }}
                                </p>

                            </div>


                            <div class="contact-item">

                                <strong>📧 Email</strong>

                                <p class="text-muted mt-1">
                                    {{ $kontak->email }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- MAP --}}
                <div class="col-md-7">

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                        <iframe
                            src="{{ $kontak->maps }}"
                            width="100%"
                            height="400"
                            style="border:0;"
                            allowfullscreen
                            loading="lazy">
                        </iframe>

                    </div>

                </div>

            </div>

        @endif

    </div>

</section>



{{-- ===================================================== --}}
{{-- CSS --}}
{{-- ===================================================== --}}

<style>

/* ================= HERO BANNER ================= */

.hero-banner {

    position: relative;

    min-height: 540px;

    background-image:
    url("{{ asset('uploads/banner/banner.jpg') }}");

    background-size: cover;

    background-position: center;

    display: flex;

    align-items: center;

}


/* Lapisan hijau transparan di atas banner */

.hero-overlay {

    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            90deg,
            rgba(0, 70, 45, 0.92),
            rgba(0, 100, 70, 0.70),
            rgba(0, 0, 0, 0.20)
        );

}


/* Isi Hero */

.hero-content {

    position: relative;

    z-index: 2;

    padding-top: 80px;

    padding-bottom: 80px;

}


/* Logo */

.hero-logo {

    width: 250px;

    height: 250px;

    object-fit: contain;

    background: rgba(255,255,255,.95);

    padding: 18px;

    border-radius: 50%;

    box-shadow:
        0 15px 40px rgba(0,0,0,.30);

    border:
        5px solid rgba(255,255,255,.75);

}


/* Kalau logo belum ada */

.hero-school-icon {

    width: 220px;

    height: 220px;

    margin: auto;

    display: flex;

    align-items: center;

    justify-content: center;

    background: rgba(255,255,255,.95);

    border-radius: 50%;

    font-size: 80px;

    box-shadow:
        0 15px 40px rgba(0,0,0,.30);

}


/* ================= KEPALA SEKOLAH ================= */

.kepsek-img {

    width: 280px;

    height: 340px;

    object-fit: cover;

    border-radius: 25px;

    box-shadow:
        0 15px 30px rgba(0,0,0,.15);

}


.quote-icon {

    font-size: 55px;

    color: #198754;

    line-height: 1;

}


.sambutan-text {

    text-align: justify;

    line-height: 2;

    color: #555;

    font-size: 16px;

}


/* ================= VISI MISI ================= */

.info-card {

    background: white;

    padding: 30px;

    border-radius: 20px;

    box-shadow:
        0 8px 25px rgba(0,0,0,.08);

    transition: .3s;

}


.info-card:hover {

    transform: translateY(-6px);

}


.icon-box {

    width: 55px;

    height: 55px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 15px;

    font-size: 25px;

}


/* ================= GURU ================= */

.teacher-card {

    overflow: hidden;

    transition: .3s;

}


.teacher-card:hover {

    transform: translateY(-7px);

}


.teacher-img {

    height: 300px;

    object-fit: cover;

}


/* ================= GALERI ================= */

.gallery-card {

    transition: .3s;

}


.gallery-card:hover {

    transform: translateY(-6px);

}


.gallery-img {

    width: 100%;

    height: 250px;

    object-fit: cover;

    transition: .3s;

}


.gallery-card:hover .gallery-img {

    transform: scale(1.04);

}


/* ================= BERITA ================= */

.news-card {

    transition: .3s;

}


.news-card:hover {

    transform: translateY(-6px);

}


.news-img {

    width: 100%;

    height: 220px;

    object-fit: cover;

}


/* ================= KONTAK ================= */

.contact-card {

    transition: .3s;

}


.contact-item {

    padding: 15px 0;

    border-bottom:
        1px solid #eee;

}


.contact-item:last-child {

    border-bottom: none;

}


/* ================= UMUM ================= */

html {

    scroll-behavior: smooth;

}


</style>


@endsection