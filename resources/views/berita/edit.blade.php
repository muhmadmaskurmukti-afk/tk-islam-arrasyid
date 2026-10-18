@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Berita</h2>

    <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Berita</label>
            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ $berita->judul }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ $berita->tanggal }}"
                   required>
        </div>

        <div class="mb-3">
            <label>Isi Berita</label>
            <textarea
                name="isi"
                rows="6"
                class="form-control"
                required>{{ $berita->isi }}</textarea>
        </div>

        <div class="mb-3">

            <label>Gambar Lama</label><br>

            @if($berita->gambar)
                <img src="{{ asset('uploads/berita/'.$berita->gambar) }}"
                     width="180"
                     class="mb-2">
            @endif

            <input type="file"
                   name="gambar"
                   class="form-control">

        </div>

        <button class="btn btn-success">
            Update
        </button>

        <a href="{{ route('berita.index') }}"
           class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>

@endsection