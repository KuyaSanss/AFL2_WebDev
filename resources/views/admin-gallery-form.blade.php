@extends('layouts.admin')

@php($image = $image ?? null)
@section('title', ($image ? 'Ganti Foto Galeri' : 'Tambah Foto Galeri').' - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $image ? 'Ganti Foto Galeri' : 'Tambah Foto Galeri' }}</h1>
            <p>Pilih foto JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.</p>
        </div>
        <a href="{{ route('admin.gallery.index') }}" class="admin-button admin-button--quiet">← Kembali</a>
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

        <form action="{{ $image ? route('admin.gallery.update', $image->filename) : route('admin.gallery.store') }}"
              method="POST" enctype="multipart/form-data" class="admin-form">
            @csrf
            @if ($image)
                @method('PUT')
            @endif

            <div class="admin-field">
                <label for="image">{{ $image ? 'Pilih foto pengganti' : 'Pilih foto' }}</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
                @error('image') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            @if ($image)
                <img class="admin-form-preview" src="{{ asset('images/galeri/'.$image->filename) }}" alt="Foto {{ $image->filename }}">
            @endif

            <div class="admin-form-actions">
                <button type="submit" class="admin-button admin-button--primary">Simpan</button>
                <a href="{{ route('admin.gallery.index') }}" class="admin-button admin-button--quiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
