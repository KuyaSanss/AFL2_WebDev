<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $cari     = $request->cari;
        $urutan   = $request->urutan;
        $category = $request->category;

        // Eager loading: relasi category dimuat sekaligus (menghindari N+1 query)
        $query = Barang::with('category');

        if ($cari) {
            $query->where('name', 'like', '%' . $cari . '%');
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        if ($urutan == 'termurah') {
            $query->orderBy('hargaJual', 'asc');
        } elseif ($urutan == 'termahal') {
            $query->orderBy('hargaJual', 'desc');
        } else {
            $query->orderBy('number', 'asc');
        }

        $barangs    = $query->paginate(50)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('catalogue', compact('barangs', 'cari', 'urutan', 'category', 'categories'));
    }
}
