@csrf
@if (isset($game))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $game->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-600">Nama Game</label>
        <input type="text" name="name" value="{{ old('name', $game->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Tipe Game</label>
        <select name="type" class="form-select @error('type') is-invalid @enderror">
            @foreach (['drag_drop' => 'Drag & Drop', 'puzzle' => 'Puzzle', 'tebak_tempat_sampah' => 'Tebak Tempat Sampah'] as $key => $label)
                <option value="{{ $key }}" {{ old('type', $game->type ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control input-preview-image" accept="image/*" data-preview-target="previewGameThumb">
        <small class="text-muted">Rekomendasi ukuran: 1200 x 675 px (16:9) · JPG/PNG/WEBP · maks. 2MB.</small>
        <img id="previewGameThumb" src="{{ (isset($game) && $game->thumbnail) ? asset('storage/' . $game->thumbnail) : '' }}" class="img-thumbnail mt-2 {{ (isset($game) && $game->thumbnail) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                {{ old('is_active', $game->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isActive">Aktifkan Game</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $game->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Konfigurasi (JSON, opsional)</label>
        <textarea name="config" rows="4" class="form-control" placeholder='{"level": 1, "items": []}'>{{ old('config', isset($game) && $game->config ? json_encode($game->config) : '') }}</textarea>
        <small class="text-muted">Digunakan untuk menyimpan data tambahan item/level game jika diperlukan.</small>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Game</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
