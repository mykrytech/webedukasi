@csrf
@if (isset($question))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $question->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-600">Kategori Quiz</label>
        <select name="quiz_category_id" class="form-select @error('quiz_category_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($quizCategories as $cat)
                <option value="{{ $cat->id }}" {{ old('quiz_category_id', $question->quiz_category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('quiz_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-600">Tingkat Kesulitan</label>
        <select name="difficulty" class="form-select">
            @foreach (['mudah' => 'Mudah', 'sedang' => 'Sedang', 'sulit' => 'Sulit'] as $key => $label)
                <option value="{{ $key }}" {{ old('difficulty', $question->difficulty ?? 'mudah') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-600">Urutan</label>
        <input type="number" name="order" value="{{ old('order', $question->order ?? 0) }}" class="form-control" min="0">
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Pertanyaan</label>
        <textarea name="question" rows="3" class="form-control @error('question') is-invalid @enderror">{{ old('question', $question->question ?? '') }}</textarea>
        @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Gambar Soal (opsional)</label>
        <input type="file" name="image" class="form-control input-preview-image" accept="image/*" data-preview-target="previewQuestionImage">
        <small class="text-muted">Rekomendasi ukuran: 800 x 450 px (16:9) · JPG/PNG/WEBP · maks. 2MB.</small>
        <img id="previewQuestionImage" src="{{ (isset($question) && $question->image) ? asset('storage/' . $question->image) : '' }}" class="img-thumbnail mt-2 {{ (isset($question) && $question->image) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Pembahasan (opsional)</label>
        <textarea name="explanation" rows="2" class="form-control">{{ old('explanation', $question->explanation ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-600 d-flex justify-content-between align-items-center">
            <span>Pilihan Jawaban <small class="text-muted">(pilih radio untuk jawaban benar)</small></span>
            <button type="button" id="btnAddAnswer" class="btn btn-sm btn-eco-outline"><i class="fa-solid fa-plus"></i> Tambah Pilihan</button>
        </label>

        <div id="answerList">
            @php $existingAnswers = old('answers', isset($question) ? $question->answers->toArray() : [['answer_text' => ''], ['answer_text' => '']]); @endphp
            @foreach ($existingAnswers as $index => $answer)
                <div class="input-group mb-2 answer-row">
                    <span class="input-group-text">
                        <input type="radio" name="correct_answer" value="{{ $index }}"
                            {{ (old('correct_answer', isset($question) ? $question->answers->search(fn($a) => $a->is_correct) : 0) == $index) ? 'checked' : '' }}>
                    </span>
                    <input type="text" name="answers[{{ $index }}][answer_text]" value="{{ is_array($answer) ? ($answer['answer_text'] ?? '') : $answer->answer_text }}" class="form-control" placeholder="Pilihan jawaban {{ $index + 1 }}">
                    <button type="button" class="btn btn-outline-danger btn-remove-answer"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endforeach
        </div>
        @error('answers') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        @error('correct_answer') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Soal</button>
        <a href="{{ route('admin.questions.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>

@push('scripts')
<script>
    let answerIndex = document.querySelectorAll('.answer-row').length;

    document.getElementById('btnAddAnswer').addEventListener('click', function () {
        if (answerIndex >= 5) return;
        const wrap = document.getElementById('answerList');
        const row = document.createElement('div');
        row.className = 'input-group mb-2 answer-row';
        row.innerHTML = `
            <span class="input-group-text"><input type="radio" name="correct_answer" value="${answerIndex}"></span>
            <input type="text" name="answers[${answerIndex}][answer_text]" class="form-control" placeholder="Pilihan jawaban ${answerIndex + 1}">
            <button type="button" class="btn btn-outline-danger btn-remove-answer"><i class="fa-solid fa-xmark"></i></button>`;
        wrap.appendChild(row);
        answerIndex++;
        bindRemoveButtons();
    });

    function bindRemoveButtons() {
        document.querySelectorAll('.btn-remove-answer').forEach(btn => {
            btn.onclick = function () {
                if (document.querySelectorAll('.answer-row').length > 2) {
                    this.closest('.answer-row').remove();
                }
            };
        });
    }
    bindRemoveButtons();
</script>
@endpush
