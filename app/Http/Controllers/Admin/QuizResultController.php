<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizResultController extends Controller
{
    public function index(Request $request)
    {
        $quizCategoryId = $request->query('quiz_category_id');
        $search = $request->query('search');

        $quizResults = QuizResult::with('quizCategory')
            ->when($quizCategoryId, fn ($query) => $query->where('quiz_category_id', $quizCategoryId))
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('participant_name', 'like', "%{$search}%")
                    ->orWhere('school_name', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $quizCategories = QuizCategory::all();

        // Leaderboard: skor tertinggi, jika seri diurutkan berdasarkan waktu tercepat
        $leaderboard = QuizResult::with('quizCategory')
            ->when($quizCategoryId, fn ($query) => $query->where('quiz_category_id', $quizCategoryId))
            ->orderByDesc('score')
            ->orderBy('time_taken')
            ->take(10)
            ->get();

        return view('admin.quiz-results.index', compact('quizResults', 'quizCategories', 'quizCategoryId', 'leaderboard'));
    }

    public function show(QuizResult $quizResult)
    {
        return view('admin.quiz-results.show', compact('quizResult'));
    }

    public function destroy(QuizResult $quizResult)
    {
        $quizResult->delete();

        return back()->with('success', 'Data hasil quiz berhasil dihapus.');
    }
}
