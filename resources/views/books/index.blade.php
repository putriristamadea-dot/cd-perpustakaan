@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data Buku</h3>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari...">
    </div>

    <div class="col-md-4">
        <select name="category_id" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<div class="card shadow">
<div class="card-body">

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Gambar</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($books as $key => $book)
<tr>
<td>{{ $books->firstItem() + $key }}</td>

<td>
@if($book->image)
<img src="{{ asset('storage/'.$book->image) }}" width="60">
@endif
</td>

<td>{{ $book->judul }}</td>
<td>{{ $book->penulis }}</td>
<td>{{ $book->category->nama_kategori }}</td>
<td>{{ $book->stok }}</td>

<td>
<a href="{{ route('books.edit',$book->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('books.destroy',$book->id) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>

</tr>
@endforeach
</tbody>
</table>

{{ $books->links() }}

</div>
</div>

@endsection