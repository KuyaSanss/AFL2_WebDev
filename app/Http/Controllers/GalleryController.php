<?php

namespace App\Http\Controllers;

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

        sort($photos, SORT_NATURAL);

        return view('gallery', compact('photos'));
    }
}
