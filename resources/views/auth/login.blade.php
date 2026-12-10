<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk Panel Admin · Damar Payung</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">

<header class="lg-header">
    <div class="lg-header-inner">
        <a class="lg-brand" href="{{ route('home') }}">
            <span class="lg-logo" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l-5 8h3l-4 7h12l-4-7h3z"/><path d="M12 18v3"/></svg>
            </span>
            <span>
                <span class="lg-brand-name">Damar Payung</span>
                <span class="lg-brand-sub">Panel Pengelola</span>
            </span>
        </a>
        <a class="lg-back" href="{{ route('home') }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
            <span>Kembali ke Situs Publik</span>
        </a>
    </div>
</header>

<main class="lg-main">
    <section class="lg-card">
        <div>
            <span class="lg-chip">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><circle cx="12" cy="11" r="2"/></svg>
                Akses Pengelola
            </span>
            <h1 class="lg-title">Masuk Panel Admin</h1>
            <p class="lg-desc">Masuk menggunakan akun petugas atau koordinator untuk mengelola transaksi loket, verifikasi bayar, dan konten wisata.</p>
        </div>

        @if(session('success'))<div class="lg-alert lg-alert-ok">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="lg-alert">{{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="lg-alert" role="alert">
                <strong>Periksa kembali isian Anda:</strong>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="lg-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="lg-field">
                <label class="lg-label" for="email">ID Petugas atau Username</label>
                <input class="lg-input @error('email') is-invalid @enderror" id="email" type="email" name="email"
                       value="{{ old('email') }}" placeholder="contoh: admin1@damarpayung.com" required autofocus>
            </div>

            <div class="lg-field">
                <div class="lg-label-row">
                    <label class="lg-label" for="password">Kata Sandi</label>
                    <a class="lg-link" href="{{ route('login.help') }}">Lupa kata sandi?</a>
                </div>
                <div class="lg-pass">
                    <input class="lg-input" id="password" type="password" name="password" placeholder="Masukkan kata sandi admin" required>
                    <button class="lg-eye" type="button" id="togglePassword" aria-label="Tampilkan kata sandi">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#414844" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>

            <label class="lg-remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>

            <button class="lg-btn" type="submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                Masuk ke Dasbor
            </button>
        </form>

        <div class="lg-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2c694e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg>
            <span>Sesi login pengelola dipantau dan dicatat otomatis pada log keamanan sistem.</span>
        </div>
    </section>
</main>

<script>
    // Tombol mata: ganti jenis input antara password dan text.
    document.getElementById('togglePassword').addEventListener('click', function () {
        var input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    });
</script>
</body>
</html>