@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Galeri</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('galeri.update',$galeri->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text"
                   name="judul"
                   class="form-control"
                   value="{{ old('judul',$galeri->judul) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label>
            <br>

            @if($galeri->gambar)

                <img src="{{ asset('uploads/galeri/'.$galeri->gambar) }}"
                     width="150"
                     class="img-thumbnail mb-2">

            @else

                Tidak ada gambar

            @endif

        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('galeri.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection