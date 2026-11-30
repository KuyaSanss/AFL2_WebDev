<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Era Jaya</title>
    <link rel="icon" href="{{ asset('images/Logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mydesign/global.css') }}?v={{ filemtime(public_path('mydesign/global.css')) }}">
    <link rel="stylesheet" href="{{ asset('mydesign/admin.css') }}?v={{ filemtime(public_path('mydesign/admin.css')) }}">
</head>
<body class="admin-login-page">
    <main class="admin-login">
        <a href="{{ route('home') }}" class="admin-login__back">← Kembali ke website</a>

        <section class="admin-login-card">
            <div class="admin-login-card__brand">
                <img src="{{ asset('images/Logo.png') }}" alt="">
                <span>ERA JAYA <small>PANEL ADMIN</small></span>
            </div>

            <p class="admin-eyebrow">SELAMAT DATANG</p>
            <h1>Login Admin</h1>
            <p class="admin-login-card__intro">Masuk untuk mengelola konten dan katalog toko.</p>

            @if (session('status'))
                <div class="admin-alert admin-alert--success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="admin-alert admin-alert--error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="admin-form">
                @csrf
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <button type="submit" class="admin-button admin-button--primary admin-button--wide">Masuk ke Dashboard</button>
            </form>
        </section>

        <p class="admin-login__footnote">Akses khusus pengelola Toko Bangunan Era Jaya.</p>
    </main>
</body>
</html>
