@extends('layouts.admin')

@section('content')

<h2>Edit Kontak</h2>

<form action="{{ route('kontak.update',$kontak->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat" class="form-control">{{ $kontak->alamat }}</textarea>
</div>

<div class="mb-3">
<label>Telepon</label>
<input type="text"
name="telepon"
value="{{ $kontak->telepon }}"
class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
name="email"
value="{{ $kontak->email }}"
class="form-control">
</div>

<div class="mb-3">
<label>Google Maps</label>
<textarea name="maps" class="form-control">{{ $kontak->maps }}</textarea>
</div>

<button class="btn btn-primary">
Update
</button>

</form>

@endsection