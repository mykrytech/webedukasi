<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'youtube_url',
        'youtube_id',
        'thumbnail',
        'category',
        'description',
        'duration',
        'views',
        'is_published',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'views' => 'integer',
            'duration' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Video $video) {
            if (empty($video->slug)) {
                $video->slug = Str::slug($video->title) . '-' . Str::random(5);
            }
            if (empty($video->youtube_id) && $video->youtube_url) {
                $video->youtube_id = self::extractYoutubeId($video->youtube_url);
            }
        });
    }

    public static function extractYoutubeId(string $url): ?string
    {
        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|v\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
        return $matches[1] ?? null;
    }

    public function getEmbedUrlAttribute(): string
    {
        return 'https://www.youtube.com/embed/' . $this->youtube_id;
    }

    /**
     * URL thumbnail yang aman dipakai di <img src="">.
     * Menangani 2 kemungkinan isi kolom `thumbnail`:
     * - URL penuh (mis. dari YouTube: https://img.youtube.com/...)
     * - Path relatif hasil upload ke disk 'public' (mis. videos/xxxx.png)
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return Str::startsWith($this->thumbnail, ['http://', 'https://'])
                ? $this->thumbnail
                : asset('storage/' . $this->thumbnail);
        }

        return $this->youtube_id
            ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg"
            : 'https://via.placeholder.com/400x225?text=No+Thumbnail';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Label kategori untuk video. Sengaja dipisah dari Article::categoryLabels()
     * meski isinya sama persis saat ini, supaya kategori video tidak ikut
     * berubah/rusak diam-diam kalau kategori artikel diubah di kemudian hari.
     */
    public static function categoryLabels(): array
    {
        return [
            'organik' => 'Sampah Organik',
            'anorganik' => 'Sampah Anorganik',
            'b3' => 'Sampah B3',
            'residu' => 'Sampah Residu',
            '3r' => 'Konsep 3R',
            'cara_memilah' => 'Cara Memilah Sampah',
            'umum' => 'Umum',
        ];
    }
}
