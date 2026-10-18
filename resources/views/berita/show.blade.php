@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-9">

            <div class="card shadow border-0 rounded-4 overflow-hidden">

                {{-- GAMBAR BERITA --}}
                @if($berita->gambar)

                    <img src="{{ asset('uploads/berita/'.$berita->gambar) }}"
                         class="w-100"
                         style="height:450px; object-fit:cover;">

                @endif


                <div class="card-body p-4 p-md-5">

                    {{-- TANGGAL --}}
                    <p class="text-muted mb-2">
                        {{ date('d F Y', strtotime($berita->tanggal)) }}
                    </p>


                    {{-- JUDUL --}}
                    <h1 class="fw-bold text-success mb-4">
                        {{ $berita->judul }}
                    </h1>


                    {{-- ISI BERITA --}}
                    <div style="text-align:justify; line-height:2; font-size:17px;">

                        {!! nl2br(e($berita->isi)) !!}

                    </div>


                    {{-- TOMBOL KEMBALI --}}
                    <div class="mt-4">

                        <a href="{{ url('/') }}"
                           class="btn btn-success">

                            ← Kembali ke Beranda

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection