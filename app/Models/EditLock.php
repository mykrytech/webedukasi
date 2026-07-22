<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Penanda "sedang diedit oleh admin X". Lihat penjelasan lengkap alur
 * kerjanya di app/Http/Controllers/Concerns/HandlesConcurrentEditing.php.
 */
class EditLock extends Model
{
    protected $fillable = [
        'lockable_type',
        'lockable_id',
        'user_id',
        'locked_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'locked_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isOwnedBy(?int $userId): bool
    {
        return $userId !== null && $this->user_id === $userId;
    }
}
