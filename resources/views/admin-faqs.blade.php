@extends('layouts.admin')

@section('title', 'Kelola FAQ - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>Kelola FAQ</h1>
            <p>Atur pertanyaan umum yang tampil di halaman depan.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="adminButton adminButtonPrimary">＋ Tambah FAQ</a>
    </section>

    <section class="adminTableCard">
        <form method="GET" action="{{ route('admin.faqs.index') }}" class="adminSearch">
            <label for="search">Cari FAQ</label>
            <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Pertanyaan atau jawaban">
            <button type="submit" class="adminButton adminButtonPrimary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.faqs.index') }}" class="adminButton adminButtonQuiet">Hapus pencarian</a>
            @endif
        </form>
        @if ($faqs->isEmpty())
            <div class="adminEmpty"><h2>Belum ada FAQ</h2><p>Tambahkan pertanyaan pertama.</p></div>
        @else
            <div class="adminTableScroll">
                <table class="adminTable">
                    <thead><tr><th>Pertanyaan</th><th>Jawaban</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($faqs as $faq)
                            <tr>
                                <td>{{ $faq->question }}</td>
                                <td>{{ $faq->answer }}</td>
                                <td><span class="adminStatus {{ $faq->isActive ? 'isActive' : 'isInactive' }}">{{ $faq->isActive ? 'Aktif' : 'Disembunyikan' }}</span></td>
                                <td>{{ $faq->sortOrder }}</td>
                                <td class="adminTableActions">
                                    <a class="adminButton adminButtonSmall adminButtonQuiet" href="{{ route('admin.faqs.edit', $faq) }}">Ubah</a>
                                    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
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
            <div class="adminPagination">{{ $faqs->links() }}</div>
        @endif
    </section>
@endsection
