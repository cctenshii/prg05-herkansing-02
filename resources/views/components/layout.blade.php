@props([
    'title' => 'Genshin List'
])

    <!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <style>
        .max-w-400 {
            max-width: 400px;
            margin: auto;
        }

        .card {
            background: #e3e3e3;
            padding: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>
<nav>
    <a href="/home">Home</a>
    <a href="/about-us">About Us</a>
    <a href="{{ route('characters.index') }}" :active="Route::is('characters.index')">Characters</a>
    <a href="/contact">Contact</a>
</nav>

<main>
    {{ $slot }}
</main>
</body>
</html>
