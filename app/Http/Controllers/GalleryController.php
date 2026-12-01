<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $directory = config('admin.gallery_path');
        $photos = [];

        if (File::isDirectory($directory)) {
            foreach (File::files($directory) as $file) {
                $extension = strtolower($file->getExtension());

                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $photos[] = $file->getFilename();
                }
            }
        }

        sort($photos, SORT_NATURAL | SORT_FLAG_CASE);

        return view('gallery', compact('photos'));
    }
}
