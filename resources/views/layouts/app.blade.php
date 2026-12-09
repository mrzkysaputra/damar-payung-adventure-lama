<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="@yield('description','Wisata alam Damar Payung, Desa Kotayasa, lereng Gunung Slamet, Banyumas: curug, river tubing, canyoning, dan camping.')">
    <title>@yield('title','Beranda') · Damar Payung Adventure</title>
    <link rel="stylesheet" href="{{ asset('css/damar.css') }}">
    @stack('head')
</head>
<body>
<header class="site-header">
    <nav class="container nav" aria-label="Navigasi utama">
        <a class="brand" href="{{ route('home') }}">Damar Payung<span> Adventure</span></a>
        @foreach([['curug.index','Curug','curug.*'],['wahana.index','Wahana','wahana.*'],['safety.index','Keselamatan','safety.*'],['ticket.create','Beli Tiket','ticket.*'],['contact','Kontak','contact']] as [$route,$label,$pattern])
            @if(Route::has($route))
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endif
        @endforeach
        @auth
            <a class="btn" href="{{ route('admin.dashboard') }}">Admin</a>
        @endauth
    </nav>
</header>

<main class="container">
    @include('layouts.flash')
    @yield('content')
</main>

<footer class="container footer">
    <strong>Damar Payung Adventure</strong>
    <span>Desa Kotayasa, Kecamatan Sumbang, Kabupaten Banyumas</span>
</footer>
</body>
</html>
