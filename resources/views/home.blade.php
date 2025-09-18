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
    <div class="navbar bg-muted text-black">
        <a href="{{ route ('home') }}">Home</a>
        <a href="{{ route ('books') }}">Books</a>
        <a href="{{ route ('authors') }}">Authors</a>
        <a href="{{ route ('categories') }}">Categories</a>
        <a href="{{ route ('about') }}">About</a>
    </div>

    <div class="content">
        <h1>Welcome to the Home Page</h1>
        <p>This is the main landing page of the website.</p>
</body>
</html>