<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'icon',
        'color',
        'image',
        'excerpt',
        'content',
        'examples',
        'processing_method',
        'order',
        'views',
        'is_published',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'views' => 'integer',
            'order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title) . '-' . Str::random(5);
            }
        });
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
