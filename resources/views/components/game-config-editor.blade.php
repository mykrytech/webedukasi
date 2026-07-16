{{-- Component: Game Config Editor --}}
{{-- Untuk mengedit konfigurasi JSON game (items, duration, rows, cols, dll) --}}

<div class="accordion mb-3" id="configAccordion">
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#configCollapse">
                <i class="fa-solid fa-sliders"></i> Konfigurasi Game
            </button>
        </h2>
        <div id="configCollapse" class="accordion-collapse collapse show" data-bs-parent="#configAccordion">
            <div class="accordion-body">
                <div class="alert alert-info mb-3">
                    <i class="fa-solid fa-info-circle"></i> Edit konfigurasi JSON untuk game ini. Jika kosong, game akan menggunakan default items.
                </div>

                <label class="form-label fw-600">JSON Konfigurasi</label>
                <textarea name="config" id="gameConfigEditor" class="form-control"
                          style="font-family: 'Courier New', monospace; min-height: 300px;"
                          placeholder='Contoh drag-drop:
{
  "items": [
    {"name": "Kulit Pisang", "emoji": "🍌", "category": "organik"},
    {"name": "Botol Plastik", "emoji": "🧴", "category": "anorganik"}
  ],
  "duration": 60,
  "lives": 3
}'>{{ old('config', $game->config ? json_encode($game->config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>

                <div class="form-text text-muted mt-2">
                    <strong>Format sesuai tipe game:</strong>
                    <div class="mt-2">
                        <strong>Drag & Drop:</strong> items (name, emoji, category), duration, lives<br>
                        <strong>Puzzle:</strong> rows, cols, image (URL)<br>
                        <strong>Tebak:</strong> items (name, emoji, correct category)
                    </div>
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-sm btn-secondary" id="btnValidateConfig">
                        <i class="fa-solid fa-check-circle"></i> Validasi JSON
                    </button>
                    <button type="button" class="btn btn-sm btn-info" id="btnFormatConfig">
                        <i class="fa-solid fa-align-left"></i> Format Rapi
                    </button>
                </div>

                <div id="configValidationResult" class="mt-2"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('btnValidateConfig')?.addEventListener('click', function () {
    const editor = document.getElementById('gameConfigEditor');
    const result = document.getElementById('configValidationResult');
    try {
        const json = JSON.parse(editor.value || '{}');
        result.innerHTML = '<div class="alert alert-success mb-0"><i class="fa-solid fa-check-circle"></i> JSON valid!</div>';
    } catch (e) {
        result.innerHTML = '<div class="alert alert-danger mb-0"><i class="fa-solid fa-exclamation-circle"></i> JSON tidak valid: ' + e.message + '</div>';
    }
});

document.getElementById('btnFormatConfig')?.addEventListener('click', function () {
    const editor = document.getElementById('gameConfigEditor');
    try {
        const json = JSON.parse(editor.value || '{}');
        editor.value = JSON.stringify(json, null, 2);
        document.getElementById('configValidationResult').innerHTML = '<div class="alert alert-success mb-0"><i class="fa-solid fa-check-circle"></i> JSON diformat!</div>';
    } catch (e) {
        document.getElementById('configValidationResult').innerHTML = '<div class="alert alert-danger mb-0"><i class="fa-solid fa-exclamation-circle"></i> JSON tidak valid: ' + e.message + '</div>';
    }
});
</script>
@endpush
