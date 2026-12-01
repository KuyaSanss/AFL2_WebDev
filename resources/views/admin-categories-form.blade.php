@extends('layouts.admin')

@php($category = $category ?? null)
@section('title', ($category ? 'Ubah Kategori' : 'Tambah Kategori').' - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $category ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>
            <p>Isi nama kategori dan keterangannya.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="admin-button admin-button--quiet">← Kembali</a>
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

        <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="admin-form">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="admin-field">
                <label for="name">Nama kategori</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required>
                @error('name') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="description">Keterangan</label>
                <textarea id="description" name="description" rows="5">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-button admin-button--primary">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="admin-button admin-button--quiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
