<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesConcurrentEditing;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use HandlesConcurrentEditing;

    public function __construct(protected ImageUploadService $imageUploader)
    {
    }

    /**
     * Setting adalah resource singleton (satu form berisi banyak baris
     * key-value), jadi tidak punya $id Eloquent tunggal seperti modul lain.
     * lockable_id dipatok konstan; "versi" untuk optimistic lock dihitung
     * dari updated_at TERBARU di antara semua baris settings.
     */
    protected const LOCK_ID = 1;

    /**
     * Peta key => [type, group]. Sebelumnya grup ditebak dari data yang SUDAH ADA
     * di database (Setting::where('key', $key)->first()->group). Karena tabel
     * settings masih kosong di awal, penyimpanan pertama selalu jatuh ke grup
     * "general" dan tidak pernah cocok dengan Setting::group('desa') /
     * Setting::group('kontak') yang dipakai di halaman publik — akibatnya data
     * yang diisi di admin terlihat seperti "tidak menampilkan apa-apa".
     */
    protected array $settingMap = [
        'site_name' => ['text', 'general'],
        'site_tagline' => ['text', 'general'],
        'site_logo' => ['image', 'general'],

        'village_name' => ['text', 'desa'],
        'village_profile' => ['text', 'desa'],
        'village_photo' => ['image', 'desa'],
        'village_population' => ['text', 'desa'],
        'village_area' => ['text', 'desa'],

        'email' => ['text', 'kontak'],
        'phone' => ['text', 'kontak'],
        'address' => ['text', 'kontak'],

        'meta_description' => ['text', 'seo'],
        'meta_keywords' => ['text', 'seo'],
    ];

    public function edit()
    {
        $settings = Setting::all()->groupBy('group');
        $lock = $this->acquireEditLock('setting', self::LOCK_ID);

        return view('admin.settings.edit', [
            'settings' => $settings,
            'lockVersion' => $this->currentSettingsVersion(),
            'lockedByOther' => $lock['locked_by_other'],
            'lockedBy' => $lock['locked_by_other'] ? $lock['lock']->user->name : null,
            'lockedAt' => $lock['locked_by_other'] ? $lock['lock']->locked_at : null,
        ]);
    }

    public function update(Request $request)
    {
        $clientVersion = $request->input('_lock_version');
        $currentVersion = $this->currentSettingsVersion();

        if ($clientVersion !== null && (string) $currentVersion !== (string) $clientVersion) {
            return back()->withInput()->withErrors([
                'conflict' => 'Pengaturan ini sudah diubah oleh admin lain sejak Anda membuka form ini. '
                    .'Perubahan Anda TIDAK disimpan agar tidak menimpa perubahan tersebut. '
                    .'Silakan muat ulang halaman untuk melihat data terbaru, lalu ulangi perubahan Anda.',
            ]);
        }

        $data = $request->except(['_token', '_method', '_lock_version']);

        foreach ($data as $key => $value) {
            [$type, $group] = $this->settingMap[$key] ?? ['text', 'general'];

            if ($request->hasFile($key)) {
                $oldPath = Setting::get($key);
                $path = $this->imageUploader->replace($request->file($key), 'settings', $oldPath);
                Setting::set($key, $path, 'image', $group);
                continue;
            }

            Setting::set($key, $value, $type, $group);
        }

        $this->releaseEditLock('setting', self::LOCK_ID);

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    protected function currentSettingsVersion(): int
    {
        $latest = Setting::max('updated_at');

        return $latest ? Carbon::parse($latest)->timestamp : 0;
    }
}
