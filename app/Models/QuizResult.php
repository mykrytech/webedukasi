<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_category_id',
        'participant_name',
        'school_name',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'score',
        'time_taken',
        'badge',
        'answers_detail',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'total_questions' => 'integer',
            'correct_answers' => 'integer',
            'wrong_answers' => 'integer',
            'time_taken' => 'integer',
            'answers_detail' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quizCategory()
    {
        return $this->belongsTo(QuizCategory::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function calculateBadge(): string
    {
        return match (true) {
            $this->score >= 90 => 'Master Eco Warrior',
            $this->score >= 75 => 'Eco Hero',
            $this->score >= 60 => 'Eco Explorer',
            default => 'Eco Pemula',
        };
    }
}
