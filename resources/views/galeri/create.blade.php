@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Tambah Galeri</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ old('judul') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('galeri.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection