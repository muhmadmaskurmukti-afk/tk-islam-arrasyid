
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Guru TK Islam Arrasyid</h2>
        <p class="text-muted">
            Kenali para pendidik di TK Islam Arrasyid.
        </p>
    </div>

    <div class="row g-4">

        @forelse($gurus as $guru)
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">

                    @if($guru->foto)
                        <img
                            src="{{ asset('uploads/guru/'.$guru->foto) }}"
                            class="rounded-3 mx-auto mb-3"
                            style="width: 100%; height: 230px; object-fit: cover;"
                            alt="{{ $guru->nama }}">
                    @else
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 100%; height: 230px;">
                            <span class="text-muted">Belum ada foto</span>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-1">{{ $guru->nama }}</h5>
                    <p class="text-success mb-0">{{ $guru->jabatan }}</p>

                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada data guru.</p>
            </div>
        @endforelse

    </div>

</div>

@endsection
