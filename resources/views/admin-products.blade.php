@extends('layouts.admin')

@section('title', 'Kelola Barang - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Barang</h1>
            <p>Atur nama, stok, harga, dan kategori barang.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="adminButton adminButtonPrimary">＋ Tambah barang</a>
    </section>

    <section class="adminTableCard">
        <form method="GET" action="{{ route('admin.products.index') }}" class="adminSearch">
            <label for="search">Cari barang</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama atau kode barang">
            <button type="submit" class="adminButton adminButtonPrimary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.products.index') }}" class="adminButton adminButtonQuiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($barangs->isEmpty())
            <div class="adminEmpty">
                <h2>Belum ada barang</h2>
                <p>Tambahkan barang pertama untuk mulai mengelola katalog.</p>
            </div>
        @else
            <div class="adminTableScroll">
                <table class="adminTable">
                    <thead>
                        <tr><th>No.</th><th>Foto</th><th>Nama barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ $barang->number }}</td>
                                <td>
                                    @if ($barang->image)
                                        <img class="adminTableThumb" src="{{ asset('storage/'.$barang->image) }}" alt="Foto {{ $barang->name }}">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $barang->name }}</td>
                                <td>{{ $barang->category->name ?? '—' }}</td>
                                <td>{{ $barang->stok + 0 }} {{ strtolower($barang->satuan) }}</td>
                                <td>{{ $barang->hargaJual ? 'Rp '.number_format($barang->hargaJual, 0, ',', '.') : '—' }}</td>
                                <td class="adminTableActions">
                                    <a class="adminButton adminButtonSmall adminButtonQuiet" href="{{ route('admin.products.edit', $barang) }}">Ubah</a>
                                    <form action="{{ route('admin.products.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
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
            <div class="adminPagination">{{ $barangs->links() }}</div>
        @endif
    </section>
@endsection
