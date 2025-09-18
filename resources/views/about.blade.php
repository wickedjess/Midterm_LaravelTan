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
    <div class="navbar bg-success">
        <a href="{{ route ('home') }}">Home</a>
        <a href="{{ route ('books') }}">Books</a>
        <a href="{{ route ('authors') }}">Authors</a>
        <a href="{{ route ('categories') }}">Categories</a>
        <a href="{{ route ('about') }}">About</a>
    </div>
    <div class="content">
        <h1>About</h1>
        <p>This page contains information about the website.</p>
</body>
</html>