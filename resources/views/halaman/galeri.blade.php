
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Galeri TK Islam Arrasyid</h2>
        <p class="text-muted">
            Dokumentasi kegiatan dan aktivitas TK Islam Arrasyid.
        </p>
    </div>

    <div class="row g-4">

    @forelse($galeris as $galeri)

        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    @if($galeri->gambar)
                        <a href="{{ route('galeri.show', $galeri->id) }}">
    
<a href="{{ route('galeri.show', $galeri->id) }}">
    <img
        src="{{ asset('uploads/galeri/'.$galeri->gambar) }}"
        alt="{{ $galeri->judul }}"
        class="w-100"
        style="height:220px; object-fit:cover;">
</a>
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 220px;">
                            <span class="text-muted">Belum ada foto</span>
                        </div>
                    @endif

                    <div class="card-body text-center">
                        <h6 class="fw-bold mb-0">{{ $galeri->judul }}</h6>
                    </div>

                </div>
            </div>

        @empty

            <div class="col-12 text-center">
                <p class="text-muted">Belum ada foto galeri.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
