@extends('layouts.admin')

@php($category = $category ?? null)
@section('title', ($category ? 'Ubah Kategori' : 'Tambah Kategori').' - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $category ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>
            <p>Isi nama kategori dan keterangannya.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="adminButton adminButtonQuiet">← Kembali</a>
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

        <form action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="adminForm">
            @csrf
            @if ($category)
                @method('PUT')
            @endif

            <div class="adminField">
                <label for="name">Nama kategori</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required>
                @error('name') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="description">Keterangan</label>
                <textarea id="description" name="description" rows="5">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminFormActions">
                <button type="submit" class="adminButton adminButtonPrimary">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="adminButton adminButtonQuiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
