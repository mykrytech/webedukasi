<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Article;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->paginate(10);

        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        $categories = Article::categoryLabels();

        return view('admin.videos.create', compact('categories'));
    }

    public function store(VideoRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']) . '-' . Str::random(5);
        $data['youtube_id'] = Video::extractYoutubeId($data['youtube_url']);
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('videos', 'public');
        } elseif ($data['youtube_id']) {
            $data['thumbnail'] = "https://img.youtube.com/vi/{$data['youtube_id']}/hqdefault.jpg";
        }

        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(Video $video)
    {
        $categories = Article::categoryLabels();

        return view('admin.videos.edit', compact('video', 'categories'));
    }

    public function update(VideoRequest $request, Video $video)
    {
        $data = $request->validated();
        $data['youtube_id'] = Video::extractYoutubeId($data['youtube_url']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail && ! Str::startsWith($video->thumbnail, 'http')) {
                Storage::disk('public')->delete($video->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('videos', 'public');
        }

        $video->update($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        if ($video->thumbnail && ! Str::startsWith($video->thumbnail, 'http')) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();

        return back()->with('success', 'Video berhasil dihapus.');
    }
}
