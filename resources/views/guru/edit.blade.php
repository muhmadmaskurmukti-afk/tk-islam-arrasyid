@extends('layouts.admin')

@section('content')

<div class="container">

    <h2 class="mb-4">Edit Data Guru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama', $guru->nama) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text"
                   name="jabatan"
                   class="form-control"
                   value="{{ old('jabatan', $guru->jabatan) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label>
            <br>

            @if($guru->foto)
                <img src="{{ asset('uploads/guru/'.$guru->foto) }}"
                     width="120"
                     class="img-thumbnail mb-2">
            @else
                <p>Tidak ada foto.</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Foto (Opsional)</label>
            <input type="file"
                   name="foto"
                   class="form-control"
                   accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection