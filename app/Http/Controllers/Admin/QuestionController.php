<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Models\Question;
use App\Models\QuizCategory;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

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
                $data['image'] = $this->imageUploader->store($request->file('image'), 'questions');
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

        // Kategori aktif + kategori milik soal ini sendiri (walau sudah
        // dinonaktifkan), supaya kategori yang sedang dipakai tidak hilang
        // dari pilihan saat diedit.
        $quizCategories = QuizCategory::query()
            ->where('is_active', true)
            ->orWhere('id', $question->quiz_category_id)
            ->get();

        $lock = $this->acquireEditLock('question', $question->id);

        return view('admin.questions.edit', [
            'question' => $question,
            'quizCategories' => $quizCategories,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(QuestionRequest $request, Question $question)
    {
        $this->assertVersionFresh($request, $question);

        $data = $request->validated();

        // withRowLock membungkus dalam transaksi + row lock (dan mengecek
        // ulang versi di dalamnya) — DB::transaction di dalamnya otomatis
        // memakai savepoint karena Laravel mendukung transaksi bertingkat.
        $this->withRowLock($question, $request, function () use ($data, $request, $question) {
            DB::transaction(function () use ($data, $request, $question) {
                if ($request->hasFile('image')) {
                    $data['image'] = $this->imageUploader->replace($request->file('image'), 'questions', $question->image);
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
        });
        $this->releaseEditLock('question', $question->id);

        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        if ($question->image) {
            Storage::disk('public')->delete($question->image);
        }

        $question->delete();
        $this->releaseEditLock('question', $question->id);

        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
