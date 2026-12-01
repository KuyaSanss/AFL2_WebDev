<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $photos = [];

        foreach (File::files(public_path('images/galeri')) as $file) {
            $photos[] = $file->getFilename();
        }

        // SORT_NATURAL: galeri-2 muncul sebelum galeri-10
        sort($photos, SORT_NATURAL);

        return view('admin-gallery', compact('photos'));
    }

    public function create(): View
    {
        return view('admin-gallery-form');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $filename = 'galeri-'.time().'.'.$request->file('image')->extension();
        $request->file('image')->move(public_path('images/galeri'), $filename);

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil ditambahkan.');
    }

    public function edit(string $gallery): View
    {
        $filename = $this->findPhoto($gallery);

        return view('admin-gallery-form', [
            'filename' => $filename,
        ]);
    }

    public function update(Request $request, string $gallery): RedirectResponse
    {
        $oldFilename = $this->findPhoto($gallery);

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        // Simpan foto baru, lalu hapus foto lama
        $filename = 'galeri-'.time().'.'.$request->file('image')->extension();
        $request->file('image')->move(public_path('images/galeri'), $filename);
        File::delete(public_path('images/galeri/'.$oldFilename));

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil diperbarui.');
    }

    public function destroy(string $gallery): RedirectResponse
    {
        $filename = $this->findPhoto($gallery);

        File::delete(public_path('images/galeri/'.$filename));

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil dihapus.');
    }

    private function findPhoto(string $gallery): string
    {
        // basename() membuang nama folder, jadi hanya file di dalam folder galeri yang bisa dipakai
        $filename = basename($gallery);

        if (! File::exists(public_path('images/galeri/'.$filename))) {
            abort(404);
        }

        return $filename;
    }
}
