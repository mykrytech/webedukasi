<div class="quiz-play-section" wire:loading.class="quiz-is-loading">

    <div class="container">

        {{-- ===================== TAHAP 1: FORM MULAI ===================== --}}
        @if ($step === 'start')
        <div class="quiz-start-card" data-aos="zoom-in" wire:key="quiz-start">
            <div class="quiz-start-mascot">
                <img src="{{ asset('assets/images/mascot-eco.webp') }}" alt="Si Eco" onerror="this.style.display='none'">
            </div>
            <h3>{{ $quizCategory->name }}</h3>
            <p>{{ $quizCategory->description }}</p>
            @if ($quizCategory->time_limit)
                <p class="quiz-time-limit-info">
                    <i class="fa-solid fa-clock"></i>
                    Waktu pengerjaan: {{ intdiv($quizCategory->time_limit, 60) }} menit
                </p>
            @endif

            <form wire:submit="startQuiz">
                <div class="mb-3">
                    <label class="form-label">Nama Kamu</label>
                    <input type="text" wire:model="participantName" class="form-control @error('participantName') is-invalid @enderror" placeholder="Tulis namamu di sini">
                    @error('participantName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Asal Sekolah (opsional)</label>
                    <input type="text" wire:model="schoolName" class="form-control" placeholder="Nama sekolahmu">
                </div>
                <button type="submit" class="btn btn-eco-primary btn-lg w-100" wire:loading.attr="disabled" wire:target="startQuiz">
                    <span wire:loading.remove wire:target="startQuiz"><i class="fa-solid fa-play"></i> Mulai Sekarang</span>
                    <span wire:loading wire:target="startQuiz"><i class="fa-solid fa-spinner fa-spin"></i> Menyiapkan soal...</span>
                </button>
            </form>
        </div>
        @endif

        {{-- ===================== TAHAP 2: MENGERJAKAN SOAL ===================== --}}
        @if ($step === 'playing' && $this->currentQuestion)
        <div class="quiz-play-card" wire:key="quiz-playing" @if ($quizCategory->time_limit) wire:poll.1s="tick" @endif>
            <div class="quiz-top-bar">
                <div class="quiz-progress-wrap">
                    <div class="quiz-progress-info">
                        <span>Soal {{ $currentIndex + 1 }} dari {{ count($questions) }}</span>
                        @if ($quizCategory->time_limit)
                            <span id="quizTimer" class="{{ $remainingSeconds <= 30 ? 'quiz-timer-danger' : '' }}" aria-live="polite">
                                <i class="fa-solid fa-clock"></i>
                                {{ sprintf('%02d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60) }}
                            </span>
                        @endif
                        <span class="badge-difficulty badge-{{ $this->currentQuestion['difficulty'] }}">{{ ucfirst($this->currentQuestion['difficulty']) }}</span>
                    </div>
                    <div class="progress quiz-progress-bar">
                        <div class="progress-bar" role="progressbar" style="width: {{ $this->progressPercent }}%"></div>
                    </div>
                </div>

                {{-- Navigasi titik soal: klik untuk lompat ke soal tertentu, hijau = sudah dijawab --}}
                <div class="quiz-dot-nav">
                    @foreach ($questions as $i => $q)
                        <button
                            type="button"
                            wire:click="goToQuestion({{ $i }})"
                            class="quiz-dot {{ $i === $currentIndex ? 'active' : '' }} {{ isset($selectedAnswers[$q['id']]) ? 'answered' : '' }}"
                            aria-label="Soal {{ $i + 1 }}"
                        >{{ $i + 1 }}</button>
                    @endforeach
                </div>
            </div>

            <div class="quiz-question-area" wire:key="question-{{ $this->currentQuestion['id'] }}">
                <h4 class="quiz-question-text">{{ $this->currentQuestion['question'] }}</h4>

                @if ($this->currentQuestion['image'])
                    <img src="{{ $this->currentQuestion['image'] }}" alt="Ilustrasi soal" class="quiz-question-image" loading="lazy">
                @endif

                <div class="quiz-answer-options">
                    @foreach ($this->currentQuestion['answers'] as $answer)
                        <button
                            type="button"
                            wire:click="selectAnswer({{ $this->currentQuestion['id'] }}, {{ $answer['id'] }})"
                            class="answer-option {{ ($selectedAnswers[$this->currentQuestion['id']] ?? null) === $answer['id'] ? 'selected' : '' }}"
                        >
                            <span class="answer-option-check"><i class="fa-solid fa-check"></i></span>
                            <span class="answer-option-text">{{ $answer['answer_text'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="quiz-nav-buttons">
                <button wire:click="prevQuestion" class="btn btn-eco-outline" type="button" @disabled($currentIndex === 0)>
                    <i class="fa-solid fa-arrow-left"></i> Sebelumnya
                </button>

                @if ($currentIndex < count($questions) - 1)
                    <button wire:click="nextQuestion" class="btn btn-eco-primary" type="button">
                        Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                    </button>
                @else
                    <button
                        type="button"
                        class="btn btn-eco-yellow"
                        wire:loading.attr="disabled"
                        wire:target="finishQuiz"
                        x-data
                        x-on:click="
                            const total = {{ count($questions) }};
                            const answered = Object.keys($wire.selectedAnswers ?? {}).length;
                            if (answered < total) {
                                if (confirm('Masih ada ' + (total - answered) + ' soal yang belum dijawab. Yakin ingin menyelesaikan quiz sekarang?')) {
                                    $wire.finishQuiz();
                                }
                            } else {
                                $wire.finishQuiz();
                            }
                        "
                    >
                        <i class="fa-solid fa-flag-checkered"></i> Selesai
                    </button>
                @endif
            </div>
        </div>
        @elseif ($step === 'playing')
        {{--
            Fallback jaga-jaga: kalau karena sebab apa pun soal saat ini tidak
            ditemukan (mis. state komponen tidak sinkron), tampilkan pesan yang
            jelas dengan tombol untuk mengulang — BUKAN halaman kosong seperti
            sebelumnya.
        --}}
        <div class="quiz-start-card text-center" wire:key="quiz-error">
            <i class="fa-solid fa-triangle-exclamation" style="font-size:2.5rem;color:var(--eco-yellow-dark)"></i>
            <h3 class="mt-3">Ups, soal gagal dimuat</h3>
            <p>Sepertinya ada gangguan saat memuat soal. Silakan coba mulai ulang quiz-nya ya.</p>
            <button type="button" class="btn btn-eco-primary btn-lg" wire:click="startQuiz">
                <i class="fa-solid fa-rotate-right"></i> Coba Lagi
            </button>
        </div>
        @endif

        {{-- ===================== TAHAP 3: HASIL ===================== --}}
        @if ($step === 'finished')
        <div class="quiz-start-card" data-aos="zoom-in" wire:key="quiz-finished">
            <h3>Quiz Selesai, {{ $participantName }}!</h3>

            @if ($timeExpired)
                <p class="quiz-time-expired-notice">
                    <i class="fa-solid fa-clock"></i> Waktu habis — quiz otomatis diselesaikan dengan jawaban yang sempat kamu pilih.
                </p>
            @endif

            <div class="result-score-circle">
                <span class="score-number">{{ rtrim(rtrim(number_format($finalScore, 1), '0'), '.') }}</span>
                <span class="score-label">Poin</span>
            </div>

            <p class="quiz-result-summary">
                Benar: <strong class="text-success">{{ $correctCount }}</strong> &middot;
                Salah: <strong class="text-danger">{{ $wrongCount }}</strong>
            </p>

            <span class="badge-eco-lg">{{ $finalBadge }}</span>

            <div class="result-actions mt-4">
                <a href="{{ route('quiz.result', $resultId) }}" class="btn btn-eco-primary">
                    <i class="fa-solid fa-list-check"></i> Lihat Pembahasan
                </a>
                @if ($finalScore >= 60)
                    <a href="{{ route('quiz.certificate', $resultId) }}" class="btn btn-eco-yellow">
                        <i class="fa-solid fa-certificate"></i> Unduh Sertifikat
                    </a>
                @endif
                <a href="{{ route('quiz.index') }}" class="btn btn-eco-outline">Quiz Lainnya</a>
            </div>
        </div>
        @endif

        {{-- LOADING OVERLAY SAAT MENYIAPKAN SOAL --}}
        <div wire:loading wire:target="startQuiz" class="quiz-loading">
            <div class="spinner-eco"></div>
            <p>Menyiapkan soal untukmu...</p>
        </div>
    </div>
</div>
