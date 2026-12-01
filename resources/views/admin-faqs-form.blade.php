@extends('layouts.admin')

@php($faq = $faq ?? null)
@section('title', ($faq ? 'Ubah FAQ' : 'Tambah FAQ').' - Admin Era Jaya')

@section('content')
    <section class="adminPageHeading">
        <div>
            <p class="adminEyebrow">MANAJEMEN TOKO</p>
            <h1>{{ $faq ? 'Ubah FAQ' : 'Tambah FAQ' }}</h1>
            <p>FAQ aktif akan ditampilkan di halaman depan.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="adminButton adminButtonQuiet">← Kembali</a>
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

        <form action="{{ $faq ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST" class="adminForm">
            @csrf
            @if ($faq)
                @method('PUT')
            @endif

            <div class="adminField">
                <label for="question">Pertanyaan</label>
                <input id="question" name="question" type="text" value="{{ old('question', $faq->question ?? '') }}" required>
                @error('question') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="answer">Jawaban</label>
                <textarea id="answer" name="answer" rows="5" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
                @error('answer') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminField">
                <label for="sortOrder">Urutan tampil</label>
                <input id="sortOrder" name="sortOrder" type="number" min="0" value="{{ old('sortOrder', $faq->sortOrder ?? 0) }}" required>
                @error('sortOrder') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminCheckboxField">
                <input type="hidden" name="isActive" value="0">
                <label>
                    <input type="checkbox" name="isActive" value="1" {{ old('isActive', $faq->isActive ?? true) ? 'checked' : '' }}>
                    <span>Tampilkan di website</span>
                </label>
                @error('isActive') <span class="adminFieldError">{{ $message }}</span> @enderror
            </div>

            <div class="adminFormActions">
                <button type="submit" class="adminButton adminButtonPrimary">Simpan</button>
                <a href="{{ route('admin.faqs.index') }}" class="adminButton adminButtonQuiet">Batal</a>
            </div>
        </form>
    </section>
@endsection
