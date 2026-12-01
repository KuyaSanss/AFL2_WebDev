@extends('layouts.admin')

@section('title', 'Kelola Barang - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Barang</h1>
            <p>Atur nama, stok, harga, dan kategori barang.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="admin-button admin-button--primary">＋ Tambah barang</a>
    </section>

    <section class="admin-table-card">
        <form method="GET" action="{{ route('admin.products.index') }}" class="admin-search">
            <label for="search">Cari barang</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama atau kode barang">
            <button type="submit" class="admin-button admin-button--primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.products.index') }}" class="admin-button admin-button--quiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($barangs->isEmpty())
            <div class="admin-empty">
                <h2>Belum ada barang</h2>
                <p>Tambahkan barang pertama untuk mulai mengelola katalog.</p>
            </div>
        @else
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr><th>No.</th><th>Foto</th><th>Nama barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ $barang->number }}</td>
                                <td>
                                    @if ($barang->image)
                                        <img class="admin-table-thumb" src="{{ asset('storage/'.$barang->image) }}" alt="Foto {{ $barang->name }}">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $barang->name }}</td>
                                <td>{{ $barang->category->name ?? '—' }}</td>
                                <td>{{ $barang->stok + 0 }} {{ strtolower($barang->satuan) }}</td>
                                <td>{{ $barang->hargaJual ? 'Rp '.number_format($barang->hargaJual, 0, ',', '.') : '—' }}</td>
                                <td class="admin-table__actions">
                                    <a class="admin-button admin-button--small admin-button--quiet" href="{{ route('admin.products.edit', $barang) }}">Ubah</a>
                                    <form action="{{ route('admin.products.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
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
            <div class="admin-pagination">{{ $barangs->links() }}</div>
        @endif
    </section>
@endsection
