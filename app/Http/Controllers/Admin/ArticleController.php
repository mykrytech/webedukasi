<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        $articles = Article::latest()->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Article::categoryLabels();

        return view('admin.articles.create', compact('categories'));
    }

    public function store(ArticleRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']) . '-' . Str::random(5);
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUploader->store($request->file('image'), 'articles');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        $categories = Article::categoryLabels();
        $lock = $this->acquireEditLock('article', $article->id);

        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => $categories,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(ArticleRequest $request, Article $article)
    {
        // Cek dini (sebelum upload file) supaya file tidak percuma
        // ter-upload kalau ternyata data sudah basi.
        $this->assertVersionFresh($request, $article);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUploader->replace($request->file('image'), 'articles', $article->image);
        }

        // Cek final di dalam transaksi + row lock supaya atomik terhadap
        // submit admin lain yang persis bersamaan.
        $this->withRowLock($article, $request, fn () => $article->update($data));
        $this->releaseEditLock('article', $article->id);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();
        $this->releaseEditLock('article', $article->id);

        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
