@extends('layouts.admin')

@section('title', 'Kelola Galeri - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Galeri</h1>
            <p>Unggah foto baru, ganti foto, atau hapus foto toko.</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="adminButton adminButtonPrimary">＋ Tambah foto</a>
    </section>

    <section class="adminTableCard">
        @if (count($photos) === 0)
            <div class="adminEmpty"><h2>Belum ada foto</h2><p>Tambahkan foto pertama untuk galeri toko.</p></div>
        @else
            <div class="adminTableScroll">
                <table class="adminTable">
                    <thead><tr><th>Foto</th><th>Nama file</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($photos as $photo)
                            <tr>
                                <td><img class="adminTableThumb" src="{{ asset('images/galeri/'.$photo) }}" alt="Foto {{ $photo }}"></td>
                                <td>{{ $photo }}</td>
                                <td class="adminTableActions">
                                    <a class="adminButton adminButtonSmall adminButtonQuiet" href="{{ route('admin.gallery.edit', $photo) }}">Ganti foto</a>
                                    <form action="{{ route('admin.gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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
        @endif
    </section>
@endsection
