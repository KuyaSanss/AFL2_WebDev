@extends('layouts.admin')

@section('title', 'Dashboard Admin - Era Jaya')

@section('content')
    <section class="admin-page-heading admin-dashboard-heading">
        <div>
            <p class="admin-eyebrow">RINGKASAN TOKO</p>
            <h1>Dashboard</h1>
            <p>Pilih bagian yang ingin dikelola.</p>
        </div>
        <span class="admin-heading-mark">EJ</span>
    </section>

    <section class="admin-dashboard-grid">
        <article class="admin-preview-card">
            <span class="admin-card-count">{{ number_format($barangCount) }}</span>
            <h2>Barang</h2>
            <p class="admin-preview-card__description">Contoh barang di katalog.</p>
            <ul class="admin-preview-list">
                @forelse ($barangs as $barang)
                    <li>{{ $barang->name }} <span>Stok {{ $barang->stok + 0 }}</span></li>
                @empty
                    <li>Belum ada barang.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.products.index') }}" class="admin-preview-link">Kelola barang →</a>
        </article>

        <article class="admin-preview-card">
            <span class="admin-card-count">{{ number_format($categoryCount) }}</span>
            <h2>Kategori</h2>
            <p class="admin-preview-card__description">Contoh kategori produk.</p>
            <ul class="admin-preview-list">
                @forelse ($categories as $category)
                    <li>{{ $category->name }} <span>{{ $category->barangs_count }} barang</span></li>
                @empty
                    <li>Belum ada kategori.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.categories.index') }}" class="admin-preview-link">Kelola kategori →</a>
        </article>

        <article class="admin-preview-card">
            <span class="admin-card-count">{{ number_format($photoCount) }}</span>
            <h2>Galeri</h2>
            <p class="admin-preview-card__description">Foto yang tampil di website.</p>
            <ul class="admin-preview-list">
                @forelse ($photos as $photo)
                    <li>{{ $photo }}</li>
                @empty
                    <li>Belum ada foto.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.gallery.index') }}" class="admin-preview-link">Kelola galeri →</a>
        </article>

        <article class="admin-preview-card">
            <span class="admin-card-count">{{ number_format($faqCount) }}</span>
            <h2>FAQ</h2>
            <p class="admin-preview-card__description">Contoh pertanyaan dari pelanggan.</p>
            <ul class="admin-preview-list">
                @forelse ($faqs as $faq)
                    <li>{{ $faq->question }} <span>{{ $faq->is_active ? 'Aktif' : 'Disembunyikan' }}</span></li>
                @empty
                    <li>Belum ada FAQ.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.faqs.index') }}" class="admin-preview-link">Kelola FAQ →</a>
        </article>

        <article class="admin-preview-card">
            <span class="admin-card-count">{{ number_format($testimonialCount) }}</span>
            <h2>Testimonial</h2>
            <p class="admin-preview-card__description">Contoh testimonial pelanggan.</p>
            <ul class="admin-preview-list">
                @forelse ($testimonials as $testimonial)
                    <li>{{ $testimonial->name }} <span>{{ $testimonial->is_active ? 'Aktif' : 'Disembunyikan' }}</span></li>
                @empty
                    <li>Belum ada testimonial.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.testimonials.index') }}" class="admin-preview-link">Kelola testimonial →</a>
        </article>
    </section>
@endsection
