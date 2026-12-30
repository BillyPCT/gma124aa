<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Aurelia</title>
    @include('partials.style')
    <style>
        .side{position:fixed;inset:0 auto 0 0;width:240px;background:var(--gelap);color:var(--gading);padding:28px 18px;display:flex;flex-direction:column;gap:8px;z-index:20;transition:.35s}
        .side .logo{margin-bottom:24px;padding:0 14px}
        .side a:not(.logo),.side button{padding:12px 14px;border-radius:8px;transition:.25s}
        .side a:not(.logo):hover,.side a.active{background:var(--hijau);color:var(--emas);padding-left:22px}
        .side form{margin-top:auto}
        .side form button{width:100%;background:none;border:1px solid var(--emas);color:var(--emas);font:inherit;cursor:pointer}
        .isi{margin-left:240px}
        .buka{position:fixed;top:12px;right:16px;z-index:30}
        @media(max-width:700px){.side{transform:translateX(-100%)}.side.open{transform:none}.isi{margin-left:0;padding-top:30px}}
    </style>
</head>
<body>
<button class="toggle buka" aria-label="Menu" onclick="document.querySelector('.side').classList.toggle('open')">☰</button>
<aside class="side">
    <a href="{{ route('home') }}" class="logo">Aurelia</a>
@foreach (['dashboard' => 'Beranda', 'dashboard.produk.index' => 'Produk', 'dashboard.profile' => 'Profile'] as $route => $label)
    <a href="{{ route($route) }}" @class(['active' => request()->routeIs(str_replace('.index', '.*', $route))])>{{ $label }}</a>
@endforeach
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button>Logout</button>
    </form>
</aside>
<div class="isi">
    <main class="wrap">
        @if (session('success')) <div class="sukses">{{ session('success') }}</div> @endif
        @yield('content')
    </main>
</div>
</body>
</html>