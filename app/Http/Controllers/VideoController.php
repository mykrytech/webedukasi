<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $videos = Video::published()
            ->when($category, fn ($query) => $query->category($category))
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Article::categoryLabels();

        return view('pages.video.index', compact('videos', 'categories', 'category', 'search'));
    }

    public function show(Video $video)
    {
        abort_unless($video->is_published, 404);

        $video->increment('views');

        $relatedVideos = Video::published()
            ->where('category', $video->category)
            ->where('id', '!=', $video->id)
            ->take(4)
            ->get();

        return view('pages.video.show', compact('video', 'relatedVideos'));
    }
}
