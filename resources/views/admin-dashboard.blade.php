@extends('layouts.admin')

@section('title', 'Dashboard Admin - Era Jaya')

@section('content')
    <section class="adminPageHeading adminDashboardHeading">
        <div>
            <p class="adminEyebrow">RINGKASAN TOKO</p>
            <h1>Dashboard</h1>
            <p>Pilih bagian yang ingin dikelola.</p>
        </div>
        <span class="adminHeadingMark">EJ</span>
    </section>

    <section class="adminDashboardGrid">
        <article class="adminPreviewCard">
            <span class="adminCardCount">{{ number_format($barangCount) }}</span>
            <h2>Barang</h2>
            <p class="adminPreviewCardDescription">Contoh barang di katalog.</p>
            <ul class="adminPreviewList">
                @forelse ($barangs as $barang)
                    <li>{{ $barang->name }} <span>Stok {{ $barang->stok + 0 }}</span></li>
                @empty
                    <li>Belum ada barang.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.products.index') }}" class="adminPreviewLink">Kelola barang →</a>
        </article>

        <article class="adminPreviewCard">
            <span class="adminCardCount">{{ number_format($categoryCount) }}</span>
            <h2>Kategori</h2>
            <p class="adminPreviewCardDescription">Contoh kategori produk.</p>
            <ul class="adminPreviewList">
                @forelse ($categories as $category)
                    <li>{{ $category->name }} <span>{{ $category->barangs_count }} barang</span></li>
                @empty
                    <li>Belum ada kategori.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.categories.index') }}" class="adminPreviewLink">Kelola kategori →</a>
        </article>

        <article class="adminPreviewCard">
            <span class="adminCardCount">{{ number_format($photoCount) }}</span>
            <h2>Galeri</h2>
            <p class="adminPreviewCardDescription">Foto yang tampil di website.</p>
            <ul class="adminPreviewList">
                @forelse ($photos as $photo)
                    <li>{{ $photo }}</li>
                @empty
                    <li>Belum ada foto.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.gallery.index') }}" class="adminPreviewLink">Kelola galeri →</a>
        </article>

        <article class="adminPreviewCard">
            <span class="adminCardCount">{{ number_format($faqCount) }}</span>
            <h2>FAQ</h2>
            <p class="adminPreviewCardDescription">Contoh pertanyaan dari pelanggan.</p>
            <ul class="adminPreviewList">
                @forelse ($faqs as $faq)
                    <li>{{ $faq->question }} <span>{{ $faq->isActive ? 'Aktif' : 'Disembunyikan' }}</span></li>
                @empty
                    <li>Belum ada FAQ.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.faqs.index') }}" class="adminPreviewLink">Kelola FAQ →</a>
        </article>

        <article class="adminPreviewCard">
            <span class="adminCardCount">{{ number_format($testimonialCount) }}</span>
            <h2>Testimonial</h2>
            <p class="adminPreviewCardDescription">Contoh testimonial pelanggan.</p>
            <ul class="adminPreviewList">
                @forelse ($testimonials as $testimonial)
                    <li>{{ $testimonial->name }} <span>{{ $testimonial->isActive ? 'Aktif' : 'Disembunyikan' }}</span></li>
                @empty
                    <li>Belum ada testimonial.</li>
                @endforelse
            </ul>
            <a href="{{ route('admin.testimonials.index') }}" class="adminPreviewLink">Kelola testimonial →</a>
        </article>
    </section>
@endsection
