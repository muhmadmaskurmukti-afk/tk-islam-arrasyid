
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">Galeri TK Islam Arrasyid</h2>
        <p class="text-muted">
            Dokumentasi kegiatan dan aktivitas TK Islam Arrasyid.
        </p>
    </div>

    
<div class="row g-3">

    @forelse($galeris as $galeri)

        @if($galeri->gambar)
            <div class="col-6 col-md-4 col-lg-3">

                <img
                    src="{{ asset('uploads/galeri/'.$galeri->gambar) }}"
                    alt="{{ $galeri->judul }}"
                    class="w-100 rounded-3"
                    style="height:220px; object-fit:cover; cursor:pointer;"
                    data-bs-toggle="modal"
                    data-bs-target="#modalGaleri"
                    onclick="tampilkanFoto(this.src, this.alt)">

            </div>
        @endif

    @empty

        <div class="col-12 text-center">
            <p class="text-muted">Belum ada foto galeri.</p>
        </div>

    @endforelse

</div>


</div>

<div class="modal fade" id="modalGaleri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">

            <div class="modal-header border-0 justify-content-end">
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center">
                <img id="gambarBesar"
                     src=""
                     class="img-fluid rounded-3"
                     style="max-height:80vh; width:auto; object-fit:contain; cursor:pointer;"
                     onclick="gantiFoto(1)">
            </div>

        </div>
    </div>
</div>


<script>
let daftarFoto = [
    @foreach($galeris as $galeri)
        @if($galeri->gambar)
            {
                src: "{{ asset('uploads/galeri/'.$galeri->gambar) }}",
                judul: @json($galeri->judul)
            },
        @endif
    @endforeach
];

let fotoAktif = 0;

function tampilkanFoto(src, judul) {
    fotoAktif = daftarFoto.findIndex(foto => foto.src === src);

    document.getElementById('gambarBesar').src = src;
    document.getElementById('judulFoto').innerText = judul;
}

function gantiFoto(arah) {
    if (daftarFoto.length <= 1) return;

    fotoAktif = (fotoAktif + arah) % daftarFoto.length;

    document.getElementById('gambarBesar').src = daftarFoto[fotoAktif].src;
    document.getElementById('judulFoto').innerText = daftarFoto[fotoAktif].judul;
}
</script>
@endsection
