@extends('layouts.admin')

@php($testimonial = $testimonial ?? null)
@section('title', ($testimonial ? 'Ubah Testimonial' : 'Tambah Testimonial').' - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $testimonial ? 'Ubah Testimonial' : 'Tambah Testimonial' }}</h1>
            <p>Testimonial aktif akan ditampilkan di halaman depan.</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}" class="adminButton adminButtonQuiet">← Kembali</a>
    </section>

    <section class="adminFormCard">
        @if ($errors->any())
            <div class="adminAlert adminAlertError" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $testimonial ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" class="adminForm">
            @csrf
            @if ($testimonial)
                @method('PUT')
            @endif

            <div class="adminField">
                <label for="name">Nama pelanggan</label>
                <input id="name" name="name" type="text" value="{{ old('name', $testimonial->name ?? '') }}" required>
                @error('name') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="role">Keterangan</label>
                <input id="role" name="role" type="text" value="{{ old('role', $testimonial->role ?? '') }}">
                @error('role') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="content">Isi testimonial</label>
                <textarea id="content" name="content" rows="5" required>{{ old('content', $testimonial->content ?? '') }}</textarea>
                @error('content') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="rating">Rating (1–5)</label>
                <input id="rating" name="rating" type="number" min="1" max="5" value="{{ old('rating', $testimonial->rating ?? 5) }}" required>
                @error('rating') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="sortOrder">Urutan tampil</label>
                <input id="sortOrder" name="sortOrder" type="number" min="0" value="{{ old('sortOrder', $testimonial->sortOrder ?? 0) }}" required>
                @error('sortOrder') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminCheckboxField">
                <input type="hidden" name="isActive" value="0">
                <label>
                    <input type="checkbox" name="isActive" value="1" {{ old('isActive', $testimonial->isActive ?? true) ? 'checked' : '' }}>
                    <span>Tampilkan di website</span>
                </label>
                @error('isActive') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminFormActions">
                <button type="submit" class="adminButton adminButtonPrimary">Simpan</button>
                <a href="{{ route('admin.testimonials.index') }}" class="adminButton adminButtonQuiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
