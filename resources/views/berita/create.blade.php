@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Tambah Berita</h2>

    <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Judul Berita</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Berita</label>
            <textarea name="isi" rows="6" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('berita.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection