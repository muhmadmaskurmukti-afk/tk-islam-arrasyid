
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Kontak TK Islam Arrasyid</h2>
        <p class="text-muted">
            Hubungi kami untuk mendapatkan informasi lebih lanjut.
        </p>
    </div>

    @if($kontak)

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold text-success">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            Alamat Sekolah
                        </h5>
                        <p class="text-muted mb-0">{{ $kontak->alamat }}</p>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h5 class="fw-bold text-success">
                            <i class="bi bi-telephone-fill me-2"></i>
                            Nomor Telepon
                        </h5>
                        <p class="text-muted mb-0">{{ $kontak->telepon }}</p>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h5 class="fw-bold text-success">
                            <i class="bi bi-envelope-fill me-2"></i>
                            Email
                        </h5>
                        <p class="text-muted mb-0">{{ $kontak->email }}</p>
                    </div>

                    @if($kontak->maps)
                        <hr>
                        <div>
                            <h5 class="fw-bold text-success mb-3">
                                <i class="bi bi-map-fill me-2"></i>
                                Lokasi Sekolah
                            </h5>
<div class="ratio ratio-16x9 rounded-3 overflow-hidden">
    <iframe
        src="{{ $kontak->maps }}"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
                        </div>
                    @endif

                </div>

            </div>
        </div>

    @else

        <div class="text-center">
            <p class="text-muted">Informasi kontak belum tersedia.</p>
        </div>

    @endif

</div>

@endsection
