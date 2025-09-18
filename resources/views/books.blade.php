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
    <div class="navbar bg-danger">
        <a href="{{ route ('home') }}">Home</a>
        <a href="{{ route ('books') }}">Books</a>
        <a href="{{ route ('authors') }}">Authors</a>
        <a href="{{ route ('categories') }}">Categories</a>
        <a href="{{ route ('about') }}">About</a>
    </div>
<div class="content container mt-4">
    <h1>Books</h1>
    <div class="row">
        @php
            $books = [
                (object)[ 'name' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'category' => 'Classic', 'description' => 'A novel set in the Roaring Twenties.' ],
                (object)[ 'name' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'category' => 'Classic', 'description' => 'A story of racial injustice in the Deep South.' ],
                (object)[ 'name' => '1984', 'author' => 'George Orwell', 'category' => 'Dystopian', 'description' => 'A chilling vision of a totalitarian future.' ],
            ];
        @endphp
        @if(count($books) > 0)
            @foreach($books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $book->name }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $book->author }}</h6>
                            <p class="card-text"><strong>Category:</strong> {{ $book->category }}</p>
                            <p class="card-text">{{ $book->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p>No books found.</p>
        @endif
    </div>
</div>

</body>
</html>