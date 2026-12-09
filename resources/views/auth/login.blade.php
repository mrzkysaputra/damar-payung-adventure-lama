<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk Admin · Damar Payung Adventure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

<header class="auth-header">
    <a class="auth-brand" href="{{ route('home') }}">
        <span class="auth-logo" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20l6-11 4 6 2-3 6 8z"/></svg>
        </span>
        Damar Payung
    </a>
    <a class="auth-back" href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
</header>

<main class="auth-main">
    <section class="auth-aside">
        <div class="auth-photo" role="img" aria-label="Pemandangan curug Damar Payung"></div>
        <h2>Kelola wisata Damar Payung dalam satu tempat</h2>
        <p>Atur kuota curug, wahana, paket, dan transaksi pengunjung dari satu halaman pengelola.</p>
    </section>

    <section class="auth-card">
        <h1>Masuk Admin</h1>
        <p class="auth-sub">Halaman ini khusus pengelola Damar Payung Adventure.</p>

        @if($errors->any())
            <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" class="auth-input" type="email" name="email"
                   value="{{ old('email') }}" placeholder="contoh: nama@damarpayung.test" required autofocus>

            <label for="password">Kata Sandi</label>
            <div class="auth-pass">
                <input id="password" class="auth-input" type="password" name="password"
                       placeholder="Masukkan kata sandi" required>
                <button type="button" class="auth-eye" id="togglePass" aria-label="Tampilkan kata sandi">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>

            <label class="auth-remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>

            <button class="auth-submit">Masuk</button>
        </form>

        <p class="auth-foot">Akun admin dibuat oleh pengelola yang sudah terdaftar. Hubungi mereka jika kamu belum punya akun.</p>
    </section>
</main>

<script>
    const toggle = document.getElementById('togglePass');
    const field = document.getElementById('password');
    toggle.addEventListener('click', () => {
        const hidden = field.type === 'password';
        field.type = hidden ? 'text' : 'password';
        toggle.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
</script>
</body>
</html>
