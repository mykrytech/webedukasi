<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $categories = Gallery::categoryLabels();

        return view('admin.galleries.create', compact('categories'));
    }

    public function store(GalleryRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $this->imageUploader->store($request->file('image'), 'galleries');

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        $categories = Gallery::categoryLabels();
        $lock = $this->acquireEditLock('gallery', $gallery->id);

        return view('admin.galleries.edit', [
            'gallery' => $gallery,
            'categories' => $categories,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(GalleryRequest $request, Gallery $gallery)
    {
        $this->assertVersionFresh($request, $gallery);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUploader->replace($request->file('image'), 'galleries', $gallery->image);
        }

        $this->withRowLock($gallery, $request, fn () => $gallery->update($data));
        $this->releaseEditLock('gallery', $gallery->id);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        $this->releaseEditLock('gallery', $gallery->id);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
