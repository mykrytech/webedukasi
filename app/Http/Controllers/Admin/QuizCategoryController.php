<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuizCategoryRequest;
use App\Models\QuizCategory;
use Illuminate\Support\Str;

class QuizCategoryController extends Controller
{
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
        return view('admin.quiz-categories.edit', compact('quizCategory'));
    }

    public function update(QuizCategoryRequest $request, QuizCategory $quizCategory)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $quizCategory->update($data);

        return redirect()->route('admin.quiz-categories.index')->with('success', 'Kategori quiz berhasil diperbarui.');
    }

    public function destroy(QuizCategory $quizCategory)
    {
        $quizCategory->delete();

        return back()->with('success', 'Kategori quiz berhasil dihapus.');
    }
}
