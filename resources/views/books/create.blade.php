@extends('layouts.app')

@section('content')

<h3>Tambah Buku</h3>

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="judul" class="form-control mb-2" placeholder="Judul">
<input type="text" name="penulis" class="form-control mb-2" placeholder="Penulis">

<select name="category_id" class="form-control mb-2">
@foreach($categories as $cat)
<option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
@endforeach
</select>

<input type="number" name="tahun_terbit" class="form-control mb-2" placeholder="Tahun">
<input type="number" name="stok" class="form-control mb-2" placeholder="Stok">

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-success">Simpan</button>

</form>

@endsection