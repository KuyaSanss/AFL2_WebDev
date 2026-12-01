@extends('layouts.admin')

@php($product = $product ?? null)
@section('title', ($product ? 'Ubah Barang' : 'Tambah Barang').' - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $product ? 'Ubah Barang' : 'Tambah Barang' }}</h1>
            <p>Isi informasi barang di bawah ini.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="adminButton adminButtonQuiet">← Kembali</a>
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

        <form action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="adminForm">
            @csrf
            @if ($product)
                @method('PUT')
            @endif

            <div class="adminField">
                <label for="number">Nomor barang</label>
                <input id="number" name="number" type="number" min="1" value="{{ old('number', $product->number ?? '') }}" required>
                @error('number') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="code">Kode barang</label>
                <input id="code" name="code" type="text" value="{{ old('code', $product->code ?? '') }}" required>
                @error('code') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="name">Nama barang</label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required>
                @error('name') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="image">Foto barang (opsional, maksimal 2 MB)</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                @error('image') <span class="adminFieldError">{{ $message }}</span> @enderror
                @if ($product?->image)
                    <img class="adminFormPreview" src="{{ asset('storage/'.$product->image) }}" alt="Foto {{ $product->name }}">
                @endif
            </div>

            <div class="adminField">
                <label for="categoryId">Kategori</label>
                <select id="categoryId" name="categoryId">
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('categoryId', $product->categoryId ?? '') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('categoryId') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="stok">Stok</label>
                <input id="stok" name="stok" type="number" min="0" step="0.01" value="{{ old('stok', $product->stok ?? 0) }}" required>
                @error('stok') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="satuan">Satuan</label>
                <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $product->satuan ?? '') }}" required>
                @error('satuan') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="hargaJual">Harga jual (Rp)</label>
                <input id="hargaJual" name="hargaJual" type="number" min="0" value="{{ old('hargaJual', $product->hargaJual ?? '') }}">
                @error('hargaJual') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminFormActions">
                <button type="submit" class="adminButton adminButtonPrimary">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="adminButton adminButtonQuiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
