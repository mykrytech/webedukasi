@csrf
@if (isset($video))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $video->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-600">Judul Video</label>
        <input type="text" name="title" value="{{ old('title', $video->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Kategori</label>
        <select name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" {{ old('category', $video->category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label fw-600">URL Youtube</label>
        <input type="text" name="youtube_url" value="{{ old('youtube_url', $video->youtube_url ?? '') }}" class="form-control @error('youtube_url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=...">
        @error('youtube_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Durasi (detik)</label>
        <input type="number" name="duration" value="{{ old('duration', $video->duration ?? '') }}" class="form-control" min="0">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Thumbnail Kustom (opsional)</label>
        <input type="file" name="thumbnail" class="form-control input-preview-image" accept="image/*" data-preview-target="previewVideoThumb">
        <small class="text-muted">Jika kosong, thumbnail Youtube dipakai otomatis. Rekomendasi ukuran: 1280 x 720 px (16:9) · JPG/PNG/WEBP · maks. 2MB.</small>
        <img id="previewVideoThumb" src="{{ (isset($video) && $video->thumbnail) ? $video->thumbnail_url : '' }}" class="img-thumbnail mt-2 d-block {{ (isset($video) && $video->thumbnail) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="form-check-input" id="isPublished"
                {{ old('is_published', $video->is_published ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isPublished">Publikasikan</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $video->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Video</button>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
