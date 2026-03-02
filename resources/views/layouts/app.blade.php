<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            📚 Library
        </a>

        <div>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm me-2">Home</a>
            <a href="{{ route('books.index') }}" class="btn btn-outline-light btn-sm me-2">Books</a>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-sm">Categories</a>
        </div>

    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>