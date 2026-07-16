@props(['message' => 'Belum ada data.', 'icon' => 'fa-box-open'])

<div class="empty-state text-center py-5">
    <i class="fa-solid {{ $icon }}"></i>
    <p>{{ $message }}</p>
</div>
