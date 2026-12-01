@extends('layouts.admin')

@php($testimonial = $testimonial ?? null)
@section('title', ($testimonial ? 'Ubah Testimonial' : 'Tambah Testimonial').' - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $testimonial ? 'Ubah Testimonial' : 'Tambah Testimonial' }}</h1>
            <p>Testimonial aktif akan ditampilkan di halaman depan.</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}" class="admin-button admin-button--quiet">← Kembali</a>
    </section>

    <section class="admin-form-card">
        @if ($errors->any())
            <div class="admin-alert admin-alert--error" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $testimonial ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" class="admin-form">
            @csrf
            @if ($testimonial)
                @method('PUT')
            @endif

            <div class="admin-field">
                <label for="name">Nama pelanggan</label>
                <input id="name" name="name" type="text" value="{{ old('name', $testimonial->name ?? '') }}" required>
                @error('name') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="role">Keterangan</label>
                <input id="role" name="role" type="text" value="{{ old('role', $testimonial->role ?? '') }}">
                @error('role') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="content">Isi testimonial</label>
                <textarea id="content" name="content" rows="5" required>{{ old('content', $testimonial->content ?? '') }}</textarea>
                @error('content') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="rating">Rating (1–5)</label>
                <input id="rating" name="rating" type="number" min="1" max="5" value="{{ old('rating', $testimonial->rating ?? 5) }}" required>
                @error('rating') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="sort_order">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" required>
                @error('sort_order') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-checkbox-field">
                <input type="hidden" name="is_active" value="0">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }}>
                    <span>Tampilkan di website</span>
                </label>
                @error('is_active') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-button admin-button--primary">Simpan</button>
                <a href="{{ route('admin.testimonials.index') }}" class="admin-button admin-button--quiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
