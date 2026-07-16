<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'category',
        'description',
        'event_date',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'order' => 'integer',
        ];
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public static function categoryLabels(): array
    {
        return [
            'sosialisasi' => 'Sosialisasi',
            'gotong_royong' => 'Gotong Royong',
            'edukasi_sekolah' => 'Edukasi Sekolah',
            'bank_sampah' => 'Bank Sampah',
            'lainnya' => 'Lainnya',
        ];
    }
}
