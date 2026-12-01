@extends('layouts.admin')

@section('title', 'Kelola FAQ - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola FAQ</h1>
            <p>Atur pertanyaan umum yang tampil di halaman depan.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="admin-button admin-button--primary">＋ Tambah FAQ</a>
    </section>

    <section class="admin-table-card">
        <form method="GET" action="{{ route('admin.faqs.index') }}" class="admin-search">
            <label for="search">Cari FAQ</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Pertanyaan atau jawaban">
            <button type="submit" class="admin-button admin-button--primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.faqs.index') }}" class="admin-button admin-button--quiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($faqs->isEmpty())
            <div class="admin-empty"><h2>Belum ada FAQ</h2><p>Tambahkan pertanyaan pertama.</p></div>
        @else
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead><tr><th>Pertanyaan</th><th>Jawaban</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($faqs as $faq)
                            <tr>
                                <td>{{ $faq->question }}</td>
                                <td>{{ $faq->answer }}</td>
                                <td><span class="admin-status {{ $faq->is_active ? 'is-active' : 'is-inactive' }}">{{ $faq->is_active ? 'Aktif' : 'Disembunyikan' }}</span></td>
                                <td>{{ $faq->sort_order }}</td>
                                <td class="admin-table__actions">
                                    <a class="admin-button admin-button--small admin-button--quiet" href="{{ route('admin.faqs.edit', $faq) }}">Ubah</a>
                                    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-button admin-button--small admin-button--danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="admin-pagination">{{ $faqs->links() }}</div>
        @endif
    </section>
@endsection
