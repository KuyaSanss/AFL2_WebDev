@extends('layouts.admin')

@php($faq = $faq ?? null)
@section('title', ($faq ? 'Ubah FAQ' : 'Tambah FAQ').' - Admin Era Jaya')

@section('content')
    <section class="admin-page-heading">
        <div>
            <p class="admin-eyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $faq ? 'Ubah FAQ' : 'Tambah FAQ' }}</h1>
            <p>FAQ aktif akan ditampilkan di halaman depan.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="admin-button admin-button--quiet">← Kembali</a>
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

        <form action="{{ $faq ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST" class="admin-form">
            @csrf
            @if ($faq)
                @method('PUT')
            @endif

            <div class="admin-field">
                <label for="question">Pertanyaan</label>
                <input id="question" name="question" type="text" value="{{ old('question', $faq->question ?? '') }}" required>
                @error('question') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="answer">Jawaban</label>
                <textarea id="answer" name="answer" rows="5" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
                @error('answer') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-field">
                <label for="sort_order">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" required>
                @error('sort_order') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-checkbox-field">
                <input type="hidden" name="is_active" value="0">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}>
                    <span>Tampilkan di website</span>
                </label>
                @error('is_active') <span class="admin-field-error">{{ $message }}</span> @enderror
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-button admin-button--primary">Simpan</button>
                <a href="{{ route('admin.faqs.index') }}" class="admin-button admin-button--quiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
