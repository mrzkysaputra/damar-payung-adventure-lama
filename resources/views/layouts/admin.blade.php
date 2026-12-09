<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Dasbor') · Admin Damar Payung</title>
    <link rel="stylesheet" href="{{ asset('css/damar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('head')
</head>
<body>
@php
    $svg = fn ($p) => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$p.'</svg>';
    $menu = [
        ['admin.dashboard',         'Dasbor & Rekap',        ['admin.dashboard'],            '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'],
        ['admin.loket.index',       'Input Transaksi Loket', ['admin.loket.*'],              '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>'],
        ['admin.tickets.validate',  'Validasi QR E-Tiket',   ['admin.tickets.*'],            '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM20 14v7M14 20h3"/>'],
        ['admin.content.index',     'Kelola Konten',         ['admin.content.*','admin.curugs.*','admin.attractions.*'], '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>'],
        ['admin.accounts.index',    'Akun Admin',            ['admin.accounts.*'],           '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14a6.5 6.5 0 0 1 3 6"/>'],
        ['admin.security.index',    'Keamanan Login',        ['admin.security.*'],           '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>'],
    ];
    $user = auth()->user();
@endphp
<div class="admin-wrap">
    <aside class="admin-side">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <i>{!! $svg('<path d="M3 20l6-10 4 6 3-4 5 8z"/>') !!}</i> Damar Payung
        </a>
        <div class="eyebrow">Panel Pengelola</div>
        <nav>
            @foreach($menu as [$route, $label, $patterns, $icon])
                @if(Route::has($route))
                    <a href="{{ route($route) }}" @if(request()->routeIs(...$patterns)) aria-current="page" @endif>
                        {!! $svg($icon) !!}{{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="admin-user">
            <div class="who">
                <span class="av">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <span><strong>{{ $user->name }}</strong><small>Admin</small></span>
            </div>
            <a class="site" href="{{ route('home') }}">↗ Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">→ Keluar</button></form>
        </div>
    </aside>
    <main class="admin-main">
        <div class="admin-context">Paguyuban Masyarakat Pariwisata · Desa Kotayasa / @yield('title','Dasbor')</div>
        @include('layouts.flash')
        @yield('content')
    </main>
</div>
</body>
</html>
