
@extends('layouts.web')

@section('content')

<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="text-success fw-bold">
            Struktur Organisasi
        </h2>

        <p class="text-muted">
            Struktur Organisasi TK Islam Arrasyid
        </p>
    </div>

    <div class="text-center">
        <@php
    $fotoStruktur = null;

    foreach (['jpg', 'jpeg', 'png'] as $ext) {
        $path = 'uploads/struktur/struktur-organisasi.' . $ext;

        if (file_exists(public_path($path))) {
            $fotoStruktur = $path;
            break;
        }
    }
@endphp

@if($fotoStruktur)
    <img src="{{ asset($fotoStruktur) }}"
         alt="Struktur Organisasi TK Islam Arrasyid"
         class="img-fluid rounded shadow"
         style="max-width: 900px;">
@else
    <p class="text-muted">Foto struktur organisasi belum diunggah.</p>
@endif
    </div>

</div>

@endsection
