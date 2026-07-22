<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Article;
use App\Models\Video;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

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
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'videos');
        } elseif ($data['youtube_id']) {
            $data['thumbnail'] = "https://img.youtube.com/vi/{$data['youtube_id']}/hqdefault.jpg";
        }

        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(Video $video)
    {
        $categories = Article::categoryLabels();
        $lock = $this->acquireEditLock('video', $video->id);

        return view('admin.videos.edit', [
            'video' => $video,
            'categories' => $categories,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(VideoRequest $request, Video $video)
    {
        $this->assertVersionFresh($request, $video);

        $data = $request->validated();
        $data['youtube_id'] = Video::extractYoutubeId($data['youtube_url']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageUploader->replace($request->file('thumbnail'), 'videos', $video->thumbnail);
        }

        $this->withRowLock($video, $request, fn () => $video->update($data));
        $this->releaseEditLock('video', $video->id);

        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        if ($video->thumbnail && ! Str::startsWith($video->thumbnail, 'http')) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();
        $this->releaseEditLock('video', $video->id);

        return back()->with('success', 'Video berhasil dihapus.');
    }
}
