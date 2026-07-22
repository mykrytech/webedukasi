<?php

namespace App\Http\Controllers;

use App\Models\QuizCategory;
use App\Models\QuizResult;

class QuizController extends Controller
{
    public function index()
    {
        $categories = QuizCategory::active()->withCount('questions')->get();

        return view('pages.quiz.index', compact('categories'));
    }

    /**
     * Tampilkan halaman quiz. Seluruh interaksi (ambil soal, jawab, submit)
     * ditangani oleh komponen Livewire <livewire:quiz-play> di dalam view ini,
     * sehingga tidak perlu endpoint AJAX terpisah lagi.
     */
    public function start(QuizCategory $quizCategory)
    {
        abort_unless($quizCategory->is_active, 404);
        abort_if($quizCategory->questions()->count() < 1, 404, 'Belum ada soal untuk kategori ini.');

        return view('pages.quiz.play', compact('quizCategory'));
    }

    public function result(QuizResult $quizResult)
    {
        abort_unless(
            in_array($quizResult->id, session('quiz_result_ids', [])),
            403,
            'Hasil quiz ini hanya bisa dilihat oleh peserta yang mengerjakannya.'
        );

        return view('pages.quiz.result', compact('quizResult'));
    }
}
