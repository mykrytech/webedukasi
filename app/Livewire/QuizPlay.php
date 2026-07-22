<?php

namespace App\Livewire;

use App\Models\Answer;
use App\Models\Question;
use App\Models\QuizCategory;
use App\Models\QuizResult;
use Livewire\Attributes\Validate;
use Livewire\Component;

class QuizPlay extends Component
{
    public QuizCategory $quizCategory;

    /** start | playing | finished */
    public string $step = 'start';

    #[Validate('required|string|max:255')]
    public string $participantName = '';

    public ?string $schoolName = null;

    /** Daftar soal untuk sesi ini: [['id'=>, 'question'=>, 'image'=>, 'answers'=>[['id','answer_text']]]] */
    public array $questions = [];

    public int $currentIndex = 0;

    /** [question_id => answer_id] */
    public array $selectedAnswers = [];

    public int $startTimestamp = 0;

    /** Sisa waktu (detik) untuk kategori quiz yang punya batas waktu. 0 = tanpa batas waktu. */
    public int $remainingSeconds = 0;

    /** True kalau quiz otomatis selesai karena waktu habis (bukan diklik manual). */
    public bool $timeExpired = false;

    public ?int $resultId = null;
    public ?float $finalScore = null;
    public ?string $finalBadge = null;
    public int $correctCount = 0;
    public int $wrongCount = 0;

    public function mount(QuizCategory $quizCategory): void
    {
        abort_unless($quizCategory->is_active, 404);
        abort_if($quizCategory->questions()->count() < 1, 404, 'Belum ada soal untuk kategori ini.');

        $this->quizCategory = $quizCategory;
    }

    /**
     * Mulai quiz: validasi nama, ambil soal acak beserta jawaban teracak.
     * Tidak ada reload halaman - state langsung berubah di komponen ini.
     */
    public function startQuiz(): void
    {
        $this->validate();

        $limit = min(20, $this->quizCategory->questions()->count());

        $this->questions = $this->quizCategory->questions()
            ->with('answers')
            ->inRandomOrder()
            ->take($limit)
            ->get()
            ->map(function (Question $question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'image' => $question->image ? asset('storage/'.$question->image) : null,
                    'difficulty' => $question->difficulty,
                    'answers' => $question->answers->shuffle()->values()->map(fn (Answer $a) => [
                        'id' => $a->id,
                        'answer_text' => $a->answer_text,
                    ])->toArray(),
                ];
            })
            ->toArray();

        $this->currentIndex = 0;
        $this->selectedAnswers = [];
        $this->startTimestamp = now()->timestamp;
        $this->remainingSeconds = (int) ($this->quizCategory->time_limit ?? 0);
        $this->timeExpired = false;
        $this->step = 'playing';
    }

    /**
     * Dipanggil tiap detik lewat wire:poll selama step 'playing' dan kategori
     * quiz punya batas waktu. Ketika waktu habis, quiz otomatis di-submit
     * memakai jawaban yang sudah dipilih sejauh ini (soal yang belum dijawab
     * otomatis dihitung salah, sama seperti submit manual).
     */
    public function tick(): void
    {
        if ($this->step !== 'playing' || $this->remainingSeconds <= 0) {
            return;
        }

        $this->remainingSeconds--;

        if ($this->remainingSeconds <= 0) {
            $this->timeExpired = true;
            $this->finishQuiz();
        }
    }

    /**
     * Pilih jawaban untuk soal yang sedang tampil.
     */
    public function selectAnswer(int $questionId, int $answerId): void
    {
        $this->selectedAnswers[$questionId] = $answerId;
    }

    public function nextQuestion(): void
    {
        if ($this->currentIndex < count($this->questions) - 1) {
            $this->currentIndex++;
        } else {
            $this->finishQuiz();
        }
    }

    public function prevQuestion(): void
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
        }
    }

    public function goToQuestion(int $index): void
    {
        if ($index >= 0 && $index < count($this->questions)) {
            $this->currentIndex = $index;
        }
    }

    /**
     * Hitung skor, simpan hasil ke database, tampilkan halaman hasil.
     * Semua terjadi tanpa reload — Livewire hanya melakukan request AJAX di balik layar.
     */
    public function finishQuiz(): void
    {
        if ($this->step !== 'playing') {
            return;
        }

        $correct = 0;
        $wrong = 0;
        $detail = [];

        foreach ($this->questions as $q) {
            $questionModel = Question::with('answers')->find($q['id']);
            $chosenId = $this->selectedAnswers[$q['id']] ?? null;
            $chosenAnswer = $chosenId ? Answer::find($chosenId) : null;
            $correctAnswer = $questionModel->answers->firstWhere('is_correct', true);

            $isCorrect = $chosenAnswer && $correctAnswer && $chosenAnswer->id === $correctAnswer->id;
            $isCorrect ? $correct++ : $wrong++;

            $detail[] = [
                'question_id' => $questionModel->id,
                'question' => $questionModel->question,
                'chosen_answer' => $chosenAnswer?->answer_text,
                'correct_answer' => $correctAnswer?->answer_text,
                'is_correct' => $isCorrect,
                'explanation' => $questionModel->explanation,
            ];
        }

        $total = $correct + $wrong;
        $score = $total > 0 ? round(($correct / $total) * 100, 2) : 0;
        $timeTaken = now()->timestamp - $this->startTimestamp;

        $quizResult = QuizResult::create([
            'user_id' => auth()->id(),
            'quiz_category_id' => $this->quizCategory->id,
            'participant_name' => $this->participantName,
            'school_name' => $this->schoolName,
            'total_questions' => $total,
            'correct_answers' => $correct,
            'wrong_answers' => $wrong,
            'score' => $score,
            'time_taken' => $timeTaken,
            'answers_detail' => $detail,
        ]);
        $quizResult->update(['badge' => $quizResult->calculateBadge()]);

        // Simpan kepemilikan hasil quiz ini ke session peserta yang mengerjakan,
        // supaya halaman hasil & sertifikat hanya bisa dibuka oleh peserta yang
        // baru saja mengerjakannya (bukan siapa saja yang menebak ID).
        session()->push('quiz_result_ids', $quizResult->id);

        $this->resultId = $quizResult->id;
        $this->finalScore = $score;
        $this->finalBadge = $quizResult->badge;
        $this->correctCount = $correct;
        $this->wrongCount = $wrong;
        $this->step = 'finished';
    }

    public function getCurrentQuestionProperty(): ?array
    {
        return $this->questions[$this->currentIndex] ?? null;
    }

    public function getProgressPercentProperty(): int
    {
        $total = count($this->questions);

        return $total > 0 ? (int) round((($this->currentIndex + 1) / $total) * 100) : 0;
    }

    public function render()
    {
        return view('livewire.quiz-play');
    }
}
