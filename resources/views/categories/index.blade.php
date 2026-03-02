@extends('layouts.app')

@section('content')

<h3>Data Kategori</h3>

<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jumlah Buku</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($categories as $key => $cat)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $cat->nama_kategori }}</td>
<td>{{ $cat->books_count }}</td>
<td>
<a href="{{ route('categories.edit',$cat->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('categories.destroy',$cat->id) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>

@endsection