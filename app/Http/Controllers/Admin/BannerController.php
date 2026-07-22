<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        $banners = Banner::orderBy('order')->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(BannerRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->imageUploader->store($request->file('image'), 'banners');

        Banner::create($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        $lock = $this->acquireEditLock('banner', $banner->id);

        return view('admin.banners.edit', [
            'banner' => $banner,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        $this->assertVersionFresh($request, $banner);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUploader->replace($request->file('image'), 'banners', $banner->image);
        }

        $this->withRowLock($banner, $request, fn () => $banner->update($data));
        $this->releaseEditLock('banner', $banner->id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image);
        $banner->delete();
        $this->releaseEditLock('banner', $banner->id);

        return back()->with('success', 'Banner berhasil dihapus.');
    }
}
