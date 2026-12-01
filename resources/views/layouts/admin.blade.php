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
<body class="adminBody">
    <div class="adminShell">
        <aside class="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="adminBrand">
                <img src="{{ asset('images/Logo.png') }}" alt="">
                <span><strong>ERA JAYA</strong><small>ADMIN PANEL</small></span>
            </a>

            <p class="adminNavLabel">MENU UTAMA</p>
            <nav class="adminNav" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'isActive' : '' }}"><span>⌂</span> Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'isActive' : '' }}"><span>▦</span> Barang</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'isActive' : '' }}"><span>◈</span> Kategori</a>
                <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'isActive' : '' }}"><span>▧</span> Galeri</a>
                <a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'isActive' : '' }}"><span>?</span> FAQ</a>
                <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'isActive' : '' }}"><span>☆</span> Testimonial</a>
            </nav>

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adminSiteLink">
                Lihat website <span>↗</span>
            </a>
        </aside>

        <main class="adminMain">
            <header class="adminTopbar">
                <div>
                    <span class="adminTopbarEyebrow">TOKO BANGUNAN ERA JAYA</span>
                    <strong>Panel Pengelola</strong>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="adminLogout" type="submit">Keluar <span>↗</span></button>
                </form>
            </header>

            <div class="adminContent">
                @if (session('status'))
                    <div class="adminAlert adminAlertSuccess" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
