<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Era Jaya')</title>
    <link rel="icon" href="{{ asset('images/Logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mydesign/global.css') }}?v={{ filemtime(public_path('mydesign/global.css')) }}">
    <link rel="stylesheet" href="{{ asset('mydesign/admin.css') }}?v={{ filemtime(public_path('mydesign/admin.css')) }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <img src="{{ asset('images/Logo.png') }}" alt="">
                <span><strong>ERA JAYA</strong><small>ADMIN PANEL</small></span>
            </a>

            <p class="admin-nav-label">MENU UTAMA</p>
            <nav class="admin-nav" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"><span>⌂</span> Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}"><span>▦</span> Barang</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}"><span>◈</span> Kategori</a>
                <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'is-active' : '' }}"><span>▧</span> Galeri</a>
                <a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'is-active' : '' }}"><span>?</span> FAQ</a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}"><span>☆</span> Testimonial</a>
            </nav>

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-site-link">
                Lihat website <span>↗</span>
            </a>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div>
                    <span class="admin-topbar__eyebrow">TOKO BANGUNAN ERA JAYA</span>
                    <strong>Panel Pengelola</strong>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="admin-logout" type="submit">Keluar <span>↗</span></button>
                </form>
            </header>

            <div class="admin-content">
                @if (session('status'))
                    <div class="admin-alert admin-alert--success" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
