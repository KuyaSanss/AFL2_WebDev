<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $imageNames = [];

        foreach (File::files(public_path('images/galeri')) as $image) {
            $imageNames[] = $image->getFilename();
        }

        sort($imageNames, SORT_NATURAL);

        $barangs = Barang::query()->latest('id')->limit(4)->get(['id', 'name', 'stok']);
        $barangCount = Barang::count();

        $categories = Category::query()->withCount('barangs')->orderBy('name')->limit(4)->get();
        $categoryCount = Category::count();

        $photos = array_slice($imageNames, 0, 4);
        $photoCount = count($imageNames);

        $faqs = Faq::query()->latest('id')->limit(4)->get(['id', 'question', 'isActive']);
        $faqCount = Faq::count();

        $testimonials = Testimonial::query()->latest('id')->limit(4)->get(['id', 'name', 'isActive']);
        $testimonialCount = Testimonial::count();

        return view('admin-dashboard', [
            'barangs' => $barangs,
            'barangCount' => $barangCount,
            'categories' => $categories,
            'categoryCount' => $categoryCount,
            'photos' => $photos,
            'photoCount' => $photoCount,
            'faqs' => $faqs,
            'faqCount' => $faqCount,
            'testimonials' => $testimonials,
            'testimonialCount' => $testimonialCount,
        ]);
    }
}
