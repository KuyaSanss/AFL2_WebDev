<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses sudah dibatasi oleh middleware 'auth' + 'isAdmin' di route
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            // Nomor boleh sama dengan nomor barang yang sedang diedit
            'number' => ['required', 'integer', 'min:1', Rule::unique('barangs', 'number')->ignore($this->route('product'))],
            'code' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'categoryId' => ['nullable', 'integer', 'exists:categories,id'],
            'stok' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:255'],
            'hargaJual' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
