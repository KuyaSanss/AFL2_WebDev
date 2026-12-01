@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Kategori</h1>
            <p>Buat kategori dan kelompokkan barang toko.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="adminButton adminButtonPrimary">＋ Tambah kategori</a>
    </section>

    <section class="adminTableCard">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="adminSearch">
            <label for="search">Cari kategori</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama kategori">
            <button type="submit" class="adminButton adminButtonPrimary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}" class="adminButton adminButtonQuiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($categories->isEmpty())
            <div class="adminEmpty"><h2>Belum ada kategori</h2><p>Tambahkan kategori pertama.</p></div>
        @else
            <div class="adminTableScroll">
                <table class="adminTable">
                    <thead><tr><th>Nama kategori</th><th>Keterangan</th><th>Jumlah barang</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?: '—' }}</td>
                                <td>{{ $category->barangs_count }}</td>
                                <td class="adminTableActions">
                                    <a class="adminButton adminButtonSmall adminButtonQuiet" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="adminButton adminButtonSmall adminButtonDanger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="adminPagination">{{ $categories->links() }}</div>
        @endif
    </section>
@endsection
