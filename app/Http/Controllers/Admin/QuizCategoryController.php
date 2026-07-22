<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuizCategoryRequest;
use App\Models\QuizCategory;
use Illuminate\Support\Str;

class QuizCategoryController extends Controller
{
    use HandlesConcurrentEditing;

    public function index()
    {
        $quizCategories = QuizCategory::withCount('questions')->latest()->paginate(10);

        return view('admin.quiz-categories.index', compact('quizCategories'));
    }

    public function create()
    {
        return view('admin.quiz-categories.create');
    }

    public function store(QuizCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        QuizCategory::create($data);

        return redirect()->route('admin.quiz-categories.index')->with('success', 'Kategori quiz berhasil ditambahkan.');
    }

    public function edit(QuizCategory $quizCategory)
    {
        $lock = $this->acquireEditLock('quiz_category', $quizCategory->id);

        return view('admin.quiz-categories.edit', [
            'quizCategory' => $quizCategory,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(QuizCategoryRequest $request, QuizCategory $quizCategory)
    {
        $this->assertVersionFresh($request, $quizCategory);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $this->withRowLock($quizCategory, $request, fn () => $quizCategory->update($data));
        $this->releaseEditLock('quiz_category', $quizCategory->id);

        return redirect()->route('admin.quiz-categories.index')->with('success', 'Kategori quiz berhasil diperbarui.');
    }

    public function destroy(QuizCategory $quizCategory)
    {
        $quizCategory->delete();
        $this->releaseEditLock('quiz_category', $quizCategory->id);

        return back()->with('success', 'Kategori quiz berhasil dihapus.');
    }
}
