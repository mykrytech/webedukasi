@csrf
@if (isset($article))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $article->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-600">Judul Artikel</label>
        <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Kategori</label>
        <select name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" {{ old('category', $article->category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Icon</label>
        <div class="icon-picker-wrap">
            <span class="icon-preview-box">
                <i id="iconPreview" class="{{ old('icon', $article->icon ?? '') ?: 'fa-regular fa-image' }}"></i>
            </span>
            <input type="text" name="icon" id="iconInput" value="{{ old('icon', $article->icon ?? '') }}"
                   class="form-control" placeholder="fa-solid fa-leaf"
                   oninput="document.getElementById('iconPreview').className = this.value.trim() || 'fa-regular fa-image';">
        </div>
        <div class="icon-quick-picks">
            @foreach ([
                'fa-solid fa-leaf' => 'Daun / Organik',
                'fa-solid fa-seedling' => 'Tanaman',
                'fa-solid fa-recycle' => 'Daur Ulang',
                'fa-solid fa-trash-can' => 'Tempat Sampah',
                'fa-solid fa-bottle-water' => 'Botol / Anorganik',
                'fa-solid fa-biohazard' => 'B3 / Bahaya',
                'fa-solid fa-triangle-exclamation' => 'Residu / Peringatan',
                'fa-solid fa-book' => 'Umum / Edukasi',
            ] as $class => $label)
                <button type="button" class="icon-pick-btn" title="{{ $label }}"
                        onclick="document.getElementById('iconInput').value='{{ $class }}'; document.getElementById('iconPreview').className='{{ $class }}';">
                    <i class="{{ $class }}"></i>
                </button>
            @endforeach
        </div>
        <small class="text-muted">Klik salah satu ikon di atas, atau ketik manual nama class Font Awesome.</small>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Warna</label>
        <div class="color-picker-wrap">
            <input type="color" id="colorPicker" value="{{ old('color', $article->color ?? '#22C55E') }}"
                   class="color-swatch-input"
                   oninput="document.getElementById('colorInput').value = this.value;">
            <input type="text" name="color" id="colorInput" value="{{ old('color', $article->color ?? '#22C55E') }}"
                   class="form-control" placeholder="#22C55E"
                   oninput="var v=this.value.trim(); if(/^#([0-9A-Fa-f]{3}){1,2}$/.test(v)){document.getElementById('colorPicker').value=v;}">
        </div>
        <div class="color-quick-picks">
            @foreach ([
                '#22C55E' => 'Hijau',
                '#16A34A' => 'Hijau Tua',
                '#FACC15' => 'Kuning / Emas',
                '#EF4444' => 'Merah',
                '#3B82F6' => 'Biru',
                '#94A3B8' => 'Abu-abu',
            ] as $hex => $label)
                <button type="button" class="color-pick-btn" style="background-color:{{ $hex }}" title="{{ $label }}"
                        onclick="document.getElementById('colorInput').value='{{ $hex }}'; document.getElementById('colorPicker').value='{{ $hex }}';"></button>
            @endforeach
        </div>
        <small class="text-muted">Klik warna di atas, atau pilih bebas lewat kotak warna di samping.</small>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Urutan Tampil</label>
        <input type="number" name="order" value="{{ old('order', $article->order ?? 0) }}" class="form-control" min="0">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Gambar Utama</label>
        <input type="file" name="image" class="form-control input-preview-image @error('image') is-invalid @enderror" accept="image/*" data-preview-target="previewArticleImage">
        <small class="text-muted">Rekomendasi ukuran: 1200 x 800 px (3:2) · JPG/PNG/WEBP · maks. 2MB.</small>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <img id="previewArticleImage" src="{{ (isset($article) && $article->image) ? asset('storage/' . $article->image) : '' }}" class="img-thumbnail mt-2 {{ (isset($article) && $article->image) ? '' : 'd-none' }}" style="max-height:140px">
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="form-check-input" id="isPublished"
                {{ old('is_published', $article->is_published ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isPublished">Publikasikan</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Ringkasan Singkat (Excerpt)</label>
        <textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Konten Lengkap</label>
        <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Contoh Sampah</label>
        <textarea name="examples" rows="4" class="form-control" placeholder="Contoh: kulit buah, sisa sayur, daun kering">{{ old('examples', $article->examples ?? '') }}</textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Cara Pengolahan</label>
        <textarea name="processing_method" rows="4" class="form-control">{{ old('processing_method', $article->processing_method ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Artikel
        </button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
