<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Http\Requests\GameRequest;
use App\Models\Game;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GameController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

    public function index()
    {
        $games = Game::withCount('scores')->latest()->paginate(10);

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(GameRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['config'] = $data['config'] ? json_decode($data['config'], true) : null;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageUploader->store($request->file('thumbnail'), 'games');
        }

        Game::create($data);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $lock = $this->acquireEditLock('game', $game->id);

        return view('admin.games.edit', [
            'game' => $game,
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(GameRequest $request, Game $game)
    {
        $this->assertVersionFresh($request, $game);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['config'] = $data['config'] ? json_decode($data['config'], true) : $game->config;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageUploader->replace($request->file('thumbnail'), 'games', $game->thumbnail);
        }

        $this->withRowLock($game, $request, fn () => $game->update($data));
        $this->releaseEditLock('game', $game->id);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        if ($game->thumbnail) {
            Storage::disk('public')->delete($game->thumbnail);
        }

        $game->delete();
        $this->releaseEditLock('game', $game->id);

        return back()->with('success', 'Game berhasil dihapus.');
    }
}
