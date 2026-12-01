@extends('layouts.admin')

@php($filename = $filename ?? null)
@section('title', ($filename ? 'Ganti Foto Galeri' : 'Tambah Foto Galeri').' - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $filename ? 'Ganti Foto Galeri' : 'Tambah Foto Galeri' }}</h1>
            <p>Pilih foto JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.</p>
        </div>
        <a href="{{ route('admin.gallery.index') }}" class="adminButton adminButtonQuiet">← Kembali</a>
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

        <form action="{{ $filename ? route('admin.gallery.update', $filename) : route('admin.gallery.store') }}"
              method="POST" enctype="multipart/form-data" class="adminForm">
            @csrf
            @if ($filename)
                @method('PUT')
            @endif

            <div class="adminField">
                <label for="image">{{ $filename ? 'Pilih foto pengganti' : 'Pilih foto' }}</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" required>
                @error('image') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            @if ($filename)
                <img class="adminFormPreview" src="{{ asset('images/galeri/'.$filename) }}" alt="Foto {{ $filename }}">
            @endif

            <div class="adminFormActions">
                <button type="submit" class="adminButton adminButtonPrimary">Simpan</button>
                <a href="{{ route('admin.gallery.index') }}" class="adminButton adminButtonQuiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
