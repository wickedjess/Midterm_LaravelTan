<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="{{ asset('css/bootstrap.min.css')}}" rel="Stylesheet">
</head>
<body>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <div class="navbar bg-warning">
        <a href="{{ route ('home') }}">Home</a>
        <a href="{{ route ('books') }}">Books</a>
        <a href="{{ route ('authors') }}">Authors</a>
        <a href="{{ route ('categories') }}">Categories</a>
        <a href="{{ route ('about') }}">About</a>
    </div>
    <div class="content container mt-4">
        <h1>Authors</h1>
        <div class="row">
            @php
                $authors = [
                    (object)['name' => 'Jane Austen', 'bio' => 'English novelist known for her six major novels.', 'image' => 'https://via.placeholder.com/150'],
                    (object)['name' => 'Mark Twain', 'bio' => 'American writer, humorist, entrepreneur, publisher, and lecturer.', 'image' => 'https://via.placeholder.com/150'],
                    (object)['name' => 'George Orwell', 'bio' => 'English novelist, essayist, journalist and critic.', 'image' => 'https://via.placeholder.com/150'],
                ];
            @endphp
            @foreach($authors as $author)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="{{ $author->image }}" class="card-img-top" alt="{{ $author->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $author->name }}</h5>
                            <p class="card-text">{{ $author->bio }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>