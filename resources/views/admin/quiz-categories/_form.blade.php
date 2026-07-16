@csrf
@if (isset($quizCategory)) @method('PUT') @endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-600">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $quizCategory->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Sampah Organik Dasar">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-600">Icon (Font Awesome)</label>
        <input type="text" name="icon" value="{{ old('icon', $quizCategory->icon ?? '') }}" class="form-control" placeholder="fa-solid fa-recycle">
    </div>

    <div class="col-md-3">
        <label class="form-label fw-600">Warna</label>
        <input type="text" name="color" value="{{ old('color', $quizCategory->color ?? '#22C55E') }}" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Batas Waktu (detik)</label>
        <input type="number" name="time_limit" value="{{ old('time_limit', $quizCategory->time_limit ?? 600) }}" class="form-control @error('time_limit') is-invalid @enderror" min="60">
        @error('time_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                {{ old('is_active', $quizCategory->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isActive">Aktifkan Kategori</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $quizCategory->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Kategori</button>
        <a href="{{ route('admin.quiz-categories.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
