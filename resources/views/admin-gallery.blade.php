@extends('layouts.admin')

@section('title', 'Kelola Galeri - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Galeri</h1>
            <p>Unggah foto baru, ganti foto, atau hapus foto toko.</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="admin-button admin-button--primary">＋ Tambah foto</a>
    </section>

    <section class="admin-table-card">
        @if (count($photos) === 0)
            <div class="admin-empty"><h2>Belum ada foto</h2><p>Tambahkan foto pertama untuk galeri toko.</p></div>
        @else
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead><tr><th>Foto</th><th>Nama file</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($photos as $photo)
                            <tr>
                                <td><img class="admin-table-thumb" src="{{ asset('images/galeri/'.$photo) }}" alt="Foto {{ $photo }}"></td>
                                <td>{{ $photo }}</td>
                                <td class="admin-table__actions">
                                    <a class="admin-button admin-button--small admin-button--quiet" href="{{ route('admin.gallery.edit', $photo) }}">Ganti foto</a>
                                    <form action="{{ route('admin.gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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
        @endif
    </section>
@endsection
