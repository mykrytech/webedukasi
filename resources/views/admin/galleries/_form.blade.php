@csrf
@if (isset($gallery))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $gallery->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-600">Judul Foto</label>
        <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Kategori</label>
        <select name="category" class="form-select @error('category') is-invalid @enderror">
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" {{ old('category', $gallery->category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Foto</label>
        <input type="file" name="image" class="form-control input-preview-image @error('image') is-invalid @enderror" accept="image/*" data-preview-target="previewGalleryImage">
        <small class="text-muted">Rekomendasi ukuran: 800 x 800 px (1:1, persegi) · JPG/PNG/WEBP · maks. 2MB.</small>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <img id="previewGalleryImage" src="{{ isset($gallery) ? asset('storage/' . $gallery->image) : '' }}" class="img-thumbnail mt-2 {{ isset($gallery) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Tanggal Kegiatan</label>
        <input type="date" name="event_date" value="{{ old('event_date', isset($gallery->event_date) ? $gallery->event_date->format('Y-m-d') : '') }}" class="form-control">
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $gallery->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Foto</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
