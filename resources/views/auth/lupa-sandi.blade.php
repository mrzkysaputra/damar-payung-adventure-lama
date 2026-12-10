<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Lupa Kata Sandi · Damar Payung</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">
<main class="lg-main">
    <section class="lg-card">
        <div>
            <span class="lg-chip">Bantuan Akses</span>
            <h1 class="lg-title">Lupa Kata Sandi?</h1>
            <p class="lg-desc">Reset kata sandi dilakukan oleh koordinator pengelola. Hubungi koordinator, lalu minta kata sandi baru lewat menu <strong>Akun Admin</strong> di panel pengelola.</p>
        </div>
        <a class="lg-btn" href="{{ route('login') }}">Kembali ke Halaman Masuk</a>
    </section>
</main>
</body>
</html>