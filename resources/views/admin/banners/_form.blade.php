@csrf
@if (isset($banner))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $banner->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-600">Judul Banner</label>
        <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Subjudul</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Gambar Banner</label>
        <input type="file" name="image" class="form-control input-preview-image @error('image') is-invalid @enderror" accept="image/*" data-preview-target="previewBannerImage">
        <small class="text-muted">Rekomendasi ukuran: 1920 x 600 px (lebar, untuk slider hero) · JPG/PNG/WEBP · maks. 2MB.</small>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <img id="previewBannerImage" src="{{ (isset($banner) && $banner->image) ? asset('storage/' . $banner->image) : '' }}" class="img-thumbnail mt-2 {{ (isset($banner) && $banner->image) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Posisi</label>
        <select name="position" class="form-select">
            @foreach (['hero' => 'Hero (Beranda)', 'promo' => 'Promo', 'sidebar' => 'Sidebar'] as $key => $label)
                <option value="{{ $key }}" {{ old('position', $banner->position ?? 'hero') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Link Tujuan (opsional)</label>
        <input type="text" name="link" value="{{ old('link', $banner->link ?? '') }}" class="form-control" placeholder="/quiz">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Teks Tombol</label>
        <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? '') }}" class="form-control" placeholder="Mulai Belajar">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Urutan</label>
        <input type="number" name="order" value="{{ old('order', $banner->order ?? 0) }}" class="form-control" min="0">
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isActive">Aktifkan Banner</label>
        </div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Banner</button>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
