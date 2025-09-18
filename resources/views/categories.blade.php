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
    <div class="navbar bg-dark">
        <a href="{{ route ('home') }}">Home</a>
        <a href="{{ route ('books') }}">Books</a>
        <a href="{{ route ('authors') }}">Authors</a>
        <a href="{{ route ('categories') }}">Categories</a>
        <a href="{{ route ('about') }}">About</a>
    </div>

        <div class="content container mt-4">
            <h1>Categories</h1>
            @php
                $categories = [
                    (object)['name' => 'Fiction', 'description' => 'Stories that are not real.'],
                    (object)['name' => 'Science', 'description' => 'Books about science and discovery.'],
                    (object)['name' => 'History', 'description' => 'Historical events and biographies.'],
                ];
            @endphp

            @if(isset($categories) && count($categories) > 0)
                <div class="row">
                    @foreach($categories as $category)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $category->name }}</h5>
                                    <p class="card-text">{{ $category->description }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p>No categories found.</p>
            @endif
        </div>
</body>
</html>