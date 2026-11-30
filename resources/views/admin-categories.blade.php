@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Kategori</h1>
            <p>Buat kategori dan kelompokkan barang toko.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="admin-button admin-button--primary">＋ Tambah kategori</a>
    </section>

    <section class="admin-table-card">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="admin-search">
            <label for="search">Cari kategori</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama kategori">
            <button type="submit" class="admin-button admin-button--primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}" class="admin-button admin-button--quiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($categories->isEmpty())
            <div class="admin-empty"><h2>Belum ada kategori</h2><p>Tambahkan kategori pertama.</p></div>
        @else
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead><tr><th>Nama kategori</th><th>Keterangan</th><th>Jumlah barang</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?: '—' }}</td>
                                <td>{{ $category->barangs_count }}</td>
                                <td class="admin-table__actions">
                                    <a class="admin-button admin-button--small admin-button--quiet" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
            <div class="admin-pagination">{{ $categories->links() }}</div>
        @endif
    </section>
@endsection
