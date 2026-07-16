@props(['icon', 'value', 'label'])

<div class="stat-box" data-aos="zoom-in">
    <div class="stat-icon"><i class="fa-solid {{ $icon }}"></i></div>
    <h3 class="stat-value" data-count="{{ $value }}">0</h3>
    <p class="stat-label">{{ $label }}</p>
</div>
