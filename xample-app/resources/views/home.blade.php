<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ vite_assets() ?? '' }}">
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/contact') }}">Contact</a>
    </nav>
    <h1>Welcome to the Homepage</h1>
    <p>This is the home page of your Laravel app.</p>
</body>
</html>
