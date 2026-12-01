@extends('layouts.admin')

@section('title', 'Kelola Testimonial - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Testimonial</h1>
            <p>Atur testimoni dan rating pelanggan.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="admin-button admin-button--primary">＋ Tambah testimonial</a>
    </section>

    <section class="admin-table-card">
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="admin-search">
            <label for="search">Cari testimonial</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama atau isi testimonial">
            <button type="submit" class="admin-button admin-button--primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.testimonials.index') }}" class="admin-button admin-button--quiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($testimonials->isEmpty())
            <div class="admin-empty"><h2>Belum ada testimonial</h2><p>Tambahkan testimonial pertama.</p></div>
        @else
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead><tr><th>Nama</th><th>Keterangan</th><th>Testimoni</th><th>Rating</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td>{{ $testimonial->name }}</td>
                                <td>{{ $testimonial->role ?: '—' }}</td>
                                <td>{{ $testimonial->content }}</td>
                                <td>{{ $testimonial->rating }} / 5</td>
                                <td><span class="admin-status {{ $testimonial->is_active ? 'is-active' : 'is-inactive' }}">{{ $testimonial->is_active ? 'Aktif' : 'Disembunyikan' }}</span></td>
                                <td>{{ $testimonial->sort_order }}</td>
                                <td class="admin-table__actions">
                                    <a class="admin-button admin-button--small admin-button--quiet" href="{{ route('admin.testimonials.edit', $testimonial) }}">Ubah</a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus testimonial ini?')">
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
            <div class="admin-pagination">{{ $testimonials->links() }}</div>
        @endif
    </section>
@endsection
