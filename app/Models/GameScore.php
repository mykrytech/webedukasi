<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'user_id',
        'participant_name',
        'score',
        'level',
        'time_taken',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'level' => 'integer',
            'time_taken' => 'integer',
        ];
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
