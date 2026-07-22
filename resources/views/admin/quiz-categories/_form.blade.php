@csrf
@if (isset($quizCategory))
    @method('PUT')
    {{-- Dipakai HandlesConcurrentEditing::assertVersionFresh() untuk deteksi konflik --}}
    <input type="hidden" name="_lock_version" value="{{ $quizCategory->updated_at?->timestamp }}">
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-600">Nama Kategori</label>
        <input type="text" name="name" value="{{ old('name', $quizCategory->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Sampah Organik Dasar">
        <small class="text-muted">Nama ini yang akan dilihat pengunjung saat memilih kategori quiz.</small>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label fw-600">Batas Waktu Pengerjaan</label>
        <div class="input-group">
            <input type="number" name="time_limit" value="{{ old('time_limit', $quizCategory->time_limit ?? 600) }}" class="form-control @error('time_limit') is-invalid @enderror" min="60">
            <span class="input-group-text">detik</span>
            @error('time_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <small class="text-muted">600 detik = 10 menit. Ini waktu maksimal peserta mengerjakan quiz.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Icon Kategori</label>
        <div class="icon-picker-wrap">
            <span class="icon-preview-box">
                <i id="iconPreview" class="{{ old('icon', $quizCategory->icon ?? '') ?: 'fa-regular fa-image' }}"></i>
            </span>
            <input type="text" name="icon" id="iconInput" value="{{ old('icon', $quizCategory->icon ?? '') }}"
                   class="form-control" placeholder="fa-solid fa-recycle"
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
                'fa-solid fa-question' => 'Umum / Kuis',
            ] as $class => $label)
                <button type="button" class="icon-pick-btn" title="{{ $label }}"
                        onclick="document.getElementById('iconInput').value='{{ $class }}'; document.getElementById('iconPreview').className='{{ $class }}';">
                    <i class="{{ $class }}"></i>
                </button>
            @endforeach
        </div>
        <small class="text-muted">Klik salah satu ikon di atas untuk memilih. Ikon ini akan tampil di kartu kategori quiz.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-600">Warna Kategori</label>
        <div class="color-picker-wrap">
            <input type="color" id="colorPicker" value="{{ old('color', $quizCategory->color ?? '#22C55E') }}"
                   class="color-swatch-input"
                   oninput="document.getElementById('colorInput').value = this.value;">
            <input type="text" name="color" id="colorInput" value="{{ old('color', $quizCategory->color ?? '#22C55E') }}"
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
        <small class="text-muted">Klik kotak warna untuk memilih bebas, atau pilih salah satu warna cepat di atas.</small>
    </div>

    <div class="col-12">
        <label class="form-label fw-600">Deskripsi Singkat</label>
        <textarea name="description" rows="3" class="form-control" placeholder="Contoh: Kuis seputar pengenalan jenis-jenis sampah organik dan cara mengolahnya.">{{ old('description', $quizCategory->description ?? '') }}</textarea>
        <small class="text-muted">Penjelasan singkat kategori ini, akan tampil di bawah nama kategori.</small>
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive"
                {{ old('is_active', $quizCategory->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-600" for="isActive">Aktifkan Kategori</label>
        </div>
        <small class="text-muted d-block">Jika dimatikan, kategori ini disembunyikan dan tidak bisa dimainkan pengunjung, tapi datanya tidak dihapus.</small>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-eco-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Simpan Kategori</button>
        <a href="{{ route('admin.quiz-categories.index') }}" class="btn btn-eco-outline btn-lg">Batal</a>
    </div>
</div>
