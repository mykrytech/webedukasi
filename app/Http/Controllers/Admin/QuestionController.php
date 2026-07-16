<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use App\Models\QuizCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('quizCategory')->latest()->paginate(10);

        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        $quizCategories = QuizCategory::active()->get();

        return view('admin.questions.create', compact('quizCategories'));
    }

    public function store(QuestionRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('questions', 'public');
            }

            $question = Question::create([
                'quiz_category_id' => $data['quiz_category_id'],
                'question' => $data['question'],
                'image' => $data['image'] ?? null,
                'difficulty' => $data['difficulty'],
                'explanation' => $data['explanation'] ?? null,
                'order' => $data['order'] ?? 0,
            ]);

            foreach ($data['answers'] as $index => $answer) {
                $question->answers()->create([
                    'answer_text' => $answer['answer_text'],
                    'is_correct' => (int) $data['correct_answer'] === $index,
                ]);
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        $question->load('answers');
        $quizCategories = QuizCategory::active()->get();

        return view('admin.questions.edit', compact('question', 'quizCategories'));
    }

    public function update(QuestionRequest $request, Question $question)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request, $question) {
            if ($request->hasFile('image')) {
                if ($question->image) {
                    Storage::disk('public')->delete($question->image);
                }
                $data['image'] = $request->file('image')->store('questions', 'public');
            }

            $question->update([
                'quiz_category_id' => $data['quiz_category_id'],
                'question' => $data['question'],
                'image' => $data['image'] ?? $question->image,
                'difficulty' => $data['difficulty'],
                'explanation' => $data['explanation'] ?? null,
                'order' => $data['order'] ?? 0,
            ]);

            $question->answers()->delete();
            foreach ($data['answers'] as $index => $answer) {
                $question->answers()->create([
                    'answer_text' => $answer['answer_text'],
                    'is_correct' => (int) $data['correct_answer'] === $index,
                ]);
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        if ($question->image) {
            Storage::disk('public')->delete($question->image);
        }

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
