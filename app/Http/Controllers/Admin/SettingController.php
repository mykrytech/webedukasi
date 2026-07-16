<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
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

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            [$type, $group] = $this->settingMap[$key] ?? ['text', 'general'];

            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('settings', 'public');
                Setting::set($key, $path, 'image', $group);
                continue;
            }

            Setting::set($key, $value, $type, $group);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
