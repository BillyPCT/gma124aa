<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Aurelia</title>
    @include('partials.style')
</head>
<body>
<nav class="nav">
    <a href="{{ route('home') }}" class="logo">Aurelia</a>
    <button class="toggle" aria-label="Menu" onclick="document.querySelector('.menu').classList.toggle('open')">☰</button>
    <div class="menu">
        @foreach (['home' => 'Home', 'produk' => 'Produk', 'news' => 'News'] as $route => $label)
            <a href="{{ route($route) }}" @class(['active' => request()->routeIs($route)])>{{ $label }}</a>
        @endforeach
        @auth
            <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn">Masuk</a>
        @endauth
    </div>
</nav>
<main class="wrap">@yield('content')</main>
</body>
</html>