<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

        $barangs = $query->paginate(30)->withQueryString();

        return view('admin-products', compact('barangs', 'search'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin-products-form', [
            'categories' => $categories,
        ]);
    }

    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $validated = $request->validated();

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

    public function update(UpdateBarangRequest $request, Barang $product): RedirectResponse
    {
        $validated = $request->validated();
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($validated['image']);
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
}
