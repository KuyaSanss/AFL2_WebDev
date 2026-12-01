@extends('layouts.admin')

@section('title', 'Kelola Testimonial - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola Testimonial</h1>
            <p>Atur testimoni dan rating pelanggan.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="adminButton adminButtonPrimary">＋ Tambah testimonial</a>
    </section>

    <section class="adminTableCard">
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="adminSearch">
            <label for="search">Cari testimonial</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Nama atau isi testimonial">
            <button type="submit" class="adminButton adminButtonPrimary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.testimonials.index') }}" class="adminButton adminButtonQuiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($testimonials->isEmpty())
            <div class="adminEmpty"><h2>Belum ada testimonial</h2><p>Tambahkan testimonial pertama.</p></div>
        @else
            <div class="adminTableScroll">
                <table class="adminTable">
                    <thead><tr><th>Nama</th><th>Keterangan</th><th>Testimoni</th><th>Rating</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td>{{ $testimonial->name }}</td>
                                <td>{{ $testimonial->role ?: '—' }}</td>
                                <td>{{ $testimonial->content }}</td>
                                <td>{{ $testimonial->rating }} / 5</td>
                                <td><span class="adminStatus {{ $testimonial->isActive ? 'isActive' : 'isInactive' }}">{{ $testimonial->isActive ? 'Aktif' : 'Disembunyikan' }}</span></td>
                                <td>{{ $testimonial->sortOrder }}</td>
                                <td class="adminTableActions">
                                    <a class="adminButton adminButtonSmall adminButtonQuiet" href="{{ route('admin.testimonials.edit', $testimonial) }}">Ubah</a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus testimonial ini?')">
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
            <div class="adminPagination">{{ $testimonials->links() }}</div>
        @endif
    </section>
@endsection
