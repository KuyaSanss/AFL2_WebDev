<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = $validated['search'] ?? '';

        $query = Barang::query()->with('category:id,name')->orderBy('number');

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%');
            });
        }

        $barangs = $query->paginate(10)->withQueryString();

        return view('admin-products', compact('barangs', 'search'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin-products-form', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Barang::create($validated);

        return redirect()->route('admin.products.index')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin-products-form', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Barang $product): RedirectResponse
    {
        $validated = $request->validate($this->rules($product));
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.products.index')->with('status', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $product): RedirectResponse
    {
        $image = $product->image;
        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.products.index')->with('status', 'Barang berhasil dihapus.');
    }

    private function rules(?Barang $product = null): array
    {
        return [
            'number' => ['required', 'integer', 'min:1', Rule::unique('barangs', 'number')->ignore($product?->getKey())],
            'code' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'stok' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:255'],
            'hargaJual' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
