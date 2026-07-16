<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $galleries = Gallery::when($category, fn ($query) => $query->category($category))
            ->orderByDesc('event_date')
            ->paginate(12)
            ->withQueryString();

        $categories = Gallery::categoryLabels();

        return view('pages.galeri.index', compact('galleries', 'categories', 'category'));
    }
}
