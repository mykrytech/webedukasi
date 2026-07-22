<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::active()->get()->groupBy('type');

        return view('pages.game.index', compact('games'));
    }

    public function show(Game $game)
    {
        abort_unless($game->is_active, 404);

        $view = match ($game->type) {
            'drag_drop' => 'pages.game.drag-drop',
            'puzzle' => 'pages.game.puzzle',
            'tebak_tempat_sampah' => 'pages.game.tebak-tempat-sampah',
            default => abort(404, 'Tipe game tidak dikenali.'),
        };

        $topScores = $game->topScores(10);

        return view($view, compact('game', 'topScores'));
    }

    /**
     * Simpan skor game via AJAX setelah permainan selesai.
     */
    public function storeScore(Request $request, Game $game): JsonResponse
    {
        $data = $request->validate([
            'participant_name' => ['required', 'string', 'max:255'],
            'score' => ['required', 'integer', 'min:0'],
            'level' => ['nullable', 'integer', 'min:1'],
            'time_taken' => ['nullable', 'integer', 'min:0'],
        ]);

        $gameScore = GameScore::create([
            'game_id' => $game->id,
            'user_id' => auth()->id(),
            'participant_name' => $data['participant_name'],
            'score' => $data['score'],
            'level' => $data['level'] ?? 1,
            'time_taken' => $data['time_taken'] ?? null,
        ]);

        $rank = GameScore::where('game_id', $game->id)
            ->where('score', '>', $gameScore->score)
            ->count() + 1;

        return response()->json([
            'success' => true,
            'score' => $gameScore->score,
            'rank' => $rank,
        ]);
    }
}
