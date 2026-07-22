{{-- Peringatan pessimistic lock: admin lain sedang membuka form ini --}}
@if (!empty($lockedByOther))
    <div class="alert alert-warning d-flex align-items-start gap-2 mb-4" role="alert">
        <i class="fa-solid fa-user-clock mt-1"></i>
        <div>
            <strong>Sedang diedit oleh {{ $lockedBy }}</strong>
            @if (!empty($lockedAt))
                <span class="text-muted">({{ $lockedAt->diffForHumans() }})</span>
            @endif
            <div>Anda tetap bisa melanjutkan, tapi kalau {{ $lockedBy }} menyimpan duluan, perubahan Anda akan otomatis ditolak saat disimpan agar tidak saling menimpa.</div>
        </div>
    </div>
@endif

{{-- Pesan konflik dari optimistic lock (lihat HandlesConcurrentEditing::assertVersionFresh) --}}
@error('conflict')
    <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
        <i class="fa-solid fa-triangle-exclamation mt-1"></i>
        <div>{{ $message }}</div>
    </div>
@enderror
