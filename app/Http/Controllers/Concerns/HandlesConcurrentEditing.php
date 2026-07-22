<?php

namespace App\Http\Controllers\Concerns;

use App\Models\EditLock;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Menangani kasus banyak admin membuka/mengubah (CRUD) record yang sama
 * secara bersamaan, lewat dua lapis proteksi yang saling melengkapi:
 *
 * 1) PESSIMISTIC LOCK ("sedang diedit oleh ...")
 *    Saat admin membuka form edit, record ditandai terkunci selama
 *    LOCK_TTL_MINUTES menit atas nama admin tsb. Selama halaman terbuka,
 *    JS (public/assets/js/edit-lock.js) mengirim heartbeat berkala untuk
 *    memperpanjang lock, dan melepasnya saat form disubmit atau tab
 *    ditutup. Admin lain yang membuka record yang sama akan melihat
 *    banner peringatan siapa & sejak kapan. Ini HANYA peringatan dini
 *    (soft lock) — admin lain tetap boleh melanjutkan edit, karena tim
 *    KKN kecil dan saling percaya, jadi tidak diblokir keras.
 *
 * 2) OPTIMISTIC LOCK (version check) — pengaman yang benar-benar mencegah
 *    data hilang tertimpa (lost update). Form menyimpan timestamp
 *    updated_at record saat dibuka (field hidden `_lock_version`). Saat
 *    submit, timestamp itu dibandingkan ulang dengan data TERBARU di DB
 *    di dalam transaksi + row lock (lockForUpdate). Kalau sudah berubah
 *    -- tandanya admin lain sudah menyimpan duluan -- penyimpanan
 *    dibatalkan total dan admin diminta memuat ulang data terbaru.
 *
 * Dipakai di semua controller CRUD admin: Article, Video, Gallery, Game,
 * Banner, Question, QuizCategory, dan Setting (lihat masing-masing
 * controller untuk contoh pemakaian di method edit()/update()/destroy()).
 */
trait HandlesConcurrentEditing
{
    /** Berapa lama lock bertahan tanpa heartbeat sebelum dianggap basi. */
    protected int $lockTtlMinutes = 5;

    /**
     * Whitelist kunci lockable_type yang valid, dipakai juga oleh
     * EditLockController untuk memvalidasi request heartbeat/release dari
     * JS (mencegah client mengirim tipe sembarangan).
     */
    public static function validLockTypes(): array
    {
        return [
            'article', 'video', 'gallery', 'game',
            'banner', 'question', 'quiz_category', 'setting',
        ];
    }

    /**
     * Ambil / perpanjang pessimistic lock untuk record ini atas nama admin
     * yang sedang login. Panggil di awal method edit().
     *
     * @return array{locked_by_other: bool, lock: ?EditLock}
     */
    protected function acquireEditLock(string $type, int $id): array
    {
        $userId = (int) auth()->id();

        return DB::transaction(function () use ($type, $id, $userId) {
            $lock = EditLock::where('lockable_type', $type)
                ->where('lockable_id', $id)
                ->lockForUpdate()
                ->first();

            if ($lock && ! $lock->isExpired() && ! $lock->isOwnedBy($userId)) {
                return ['locked_by_other' => true, 'lock' => $lock->load('user')];
            }

            $lock = EditLock::updateOrCreate(
                ['lockable_type' => $type, 'lockable_id' => $id],
                [
                    'user_id' => $userId,
                    'locked_at' => now(),
                    'expires_at' => now()->addMinutes($this->lockTtlMinutes),
                ]
            );

            return ['locked_by_other' => false, 'lock' => $lock];
        });
    }

    /**
     * Lepas lock milik admin yang login untuk record ini. Panggil setelah
     * update()/destroy() sukses. Juga dipanggil lewat endpoint
     * admin.locks.release saat admin membatalkan/menutup tab form.
     */
    protected function releaseEditLock(string $type, int $id): void
    {
        EditLock::where('lockable_type', $type)
            ->where('lockable_id', $id)
            ->where('user_id', auth()->id())
            ->delete();
    }

    /**
     * Pengaman terakhir sebelum menyimpan: pastikan record belum diubah
     * admin lain sejak form edit dibuka. Lempar ValidationException
     * (otomatis redirect back + old input, seperti validasi form biasa)
     * kalau ada konflik. Panggil di awal method update(), SEBELUM data
     * divalidasi/disimpan ke $model.
     */
    protected function assertVersionFresh(Request $request, Model $model, string $timestampColumn = 'updated_at'): void
    {
        $clientVersion = $request->input('_lock_version');

        // Query ulang langsung ke DB (bukan dari $model hasil route-model
        // binding, yang sudah jadi snapshot sebelum request ini diproses)
        // supaya benar-benar dibandingkan dengan kondisi TERKINI.
        $currentVersion = $model->newQueryWithoutScopes()
            ->whereKey($model->getKey())
            ->value($timestampColumn);

        if ($clientVersion === null || $currentVersion === null) {
            return; // tidak ada yang bisa dibandingkan, lewati saja
        }

        if ((string) Carbon::parse($currentVersion)->timestamp !== (string) $clientVersion) {
            throw ValidationException::withMessages([
                'conflict' => 'Data ini sudah diubah oleh admin lain sejak Anda membuka form ini. '
                    .'Perubahan Anda TIDAK disimpan agar tidak menimpa perubahan tersebut. '
                    .'Silakan muat ulang halaman untuk melihat data terbaru, lalu ulangi perubahan Anda.',
            ]);
        }
    }

    /**
     * Bungkus proses update dengan row lock DB (lockForUpdate) supaya cek
     * versi dan penyimpanan jadi satu operasi atomik — menutup celah race
     * condition kalau dua admin submit persis bersamaan (bukan cuma
     * beda waktu buka form).
     */
    protected function withRowLock(Model $model, Request $request, \Closure $callback): mixed
    {
        return DB::transaction(function () use ($model, $request, $callback) {
            $model->newQueryWithoutScopes()->whereKey($model->getKey())->lockForUpdate()->first();

            $this->assertVersionFresh($request, $model);

            return $callback();
        });
    }
}
