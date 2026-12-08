
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('halaman.galeri') }}"
           class="btn btn-outline-success rounded-pill">
            <i class="bi bi-arrow-left"></i> Kembali ke Galeri
        </a>
    </div>

    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">
            {{ $galeri->judul }}
        </h2>
    </div>

    @if($galeri->gambar)
        <div class="text-center">
            <img
                src="{{ asset('uploads/galeri/'.$galeri->gambar) }}"
                alt="{{ $galeri->judul }}"
                class="img-fluid rounded-4 shadow"
                style="max-width:100%; height:auto; display:block; margin:auto;">
        </div>
    @endif

</div>

@endsection
