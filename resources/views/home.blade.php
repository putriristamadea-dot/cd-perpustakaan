@extends('layouts.app')

@section('content')

<!-- HERO -->
<div class="p-5 mb-4 text-white rounded shadow"
     style="background: url('https://images.unsplash.com/photo-1512820790803-83ca734da794') center/cover;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">My Library</h1>
        <p class="lead">Temukan buku favorit kamu di sini 📚</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
            Lihat Buku
        </a>
    </div>
</div>

<h3 class="text-center mb-4">📚 Buku Terbaru</h3>

<div class="row">
@foreach(\App\Models\Book::latest()->take(4)->get() as $book)
    <div class="col-md-3 mb-3">
        <div class="card shadow h-100">

            @if($book->image)
                <img src="{{ asset('storage/'.$book->image) }}"
                     class="card-img-top"
                     style="height:200px;object-fit:cover;">
            @endif

            <div class="card-body text-center">
                <h5>{{ $book->judul }}</h5>
                <p class="text-muted">{{ $book->penulis }}</p>
            </div>

        </div>
    </div>
@endforeach
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

@endsection