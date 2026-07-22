<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Models\EditLock;
use Illuminate\Http\Request;

/**
 * Endpoint kecil yang dipanggil JS (public/assets/js/edit-lock.js) dari
 * halaman edit modul manapun untuk memperpanjang ("heartbeat") atau
 * melepas pessimistic lock. Lihat HandlesConcurrentEditing untuk konsep
 * lengkapnya.
 */
class EditLockController extends Controller
{
    use HandlesConcurrentEditing;

    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:'.implode(',', self::validLockTypes()),
            'id' => 'required|integer|min:1',
        ]);

        $result = $this->acquireEditLock($validated['type'], $validated['id']);

        return response()->json([
            'ok' => ! $result['locked_by_other'],
            'locked_by_other' => $result['locked_by_other'],
            'locked_by' => $result['locked_by_other'] ? $result['lock']->user->name : null,
        ]);
    }

    public function release(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:'.implode(',', self::validLockTypes()),
            'id' => 'required|integer|min:1',
        ]);

        EditLock::where('lockable_type', $validated['type'])
            ->where('lockable_id', $validated['id'])
            ->where('user_id', auth()->id())
            ->delete();

        return response()->json(['ok' => true]);
    }
}
