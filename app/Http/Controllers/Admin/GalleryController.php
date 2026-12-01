<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $photos = $this->imageFiles();

        return view('admin-gallery', compact('photos'));
    }

    public function create(): View
    {
        return view('admin-gallery-form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $directory = config('admin.gallery_path');
        File::ensureDirectoryExists($directory);

        $filename = 'gallery-'.Str::uuid().'.'.$validated['image']->extension();
        $validated['image']->move($directory, $filename);

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil ditambahkan.');
    }

    public function edit(string $gallery): View
    {
        $filename = $this->resolveImage($gallery);

        $image = (object) [
            'id' => $filename,
            'filename' => $filename,
            'image_path' => $filename,
        ];

        return view('admin-gallery-form', [
            'image' => $image,
        ]);
    }

    public function update(Request $request, string $gallery): RedirectResponse
    {
        $oldPath = $this->resolveImage($gallery);
        $validated = $request->validate($this->rules());
        $directory = config('admin.gallery_path');

        $filename = 'gallery-'.Str::uuid().'.'.$validated['image']->extension();
        $newPath = $validated['image']->move($directory, $filename)->getPathname();

        if (! File::delete($oldPath)) {
            File::delete($newPath);
            abort(500, 'Foto lama tidak dapat dihapus setelah penggantian.');
        }

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil diperbarui.');
    }

    public function destroy(string $gallery): RedirectResponse
    {
        abort_unless(File::delete($this->resolveImage($gallery)), 500, 'Foto tidak dapat dihapus.');

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    private function imageFiles(): array
    {
        $directory = config('admin.gallery_path');

        if (! File::isDirectory($directory)) {
            return [];
        }

        $files = [];

        foreach (File::files($directory) as $file) {
            $extension = strtolower($file->getExtension());

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $files[] = $file->getFilename();
            }
        }

        sort($files, SORT_NATURAL | SORT_FLAG_CASE);

        return $files;
    }

    private function resolveImage(string $filename): string
    {
        $directory = realpath(config('admin.gallery_path'));

        if (
            $directory === false
            || ! preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\.(?:jpe?g|png|webp)\z/i', $filename)
        ) {
            abort(404);
        }

        $path = realpath($directory.DIRECTORY_SEPARATOR.$filename);

        if ($path === false || ! str_starts_with($path, $directory.DIRECTORY_SEPARATOR) || ! File::isFile($path)) {
            abort(404);
        }

        return $path;
    }
}
