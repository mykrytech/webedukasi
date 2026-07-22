<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Menyimpan gambar upload (banner, artikel, galeri, thumbnail video/game,
 * settings, dll) ke disk 'public' dan otomatis mengonversinya ke format
 * WebP tanpa mengubah alur upload yang sudah ada di controller.
 *
 * Cara pakai (menggantikan $file->store($folder, 'public')):
 *
 *   $path = $this->imageUploader->store($request->file('image'), 'articles');
 *
 * Untuk kasus update yang juga perlu menghapus file lama:
 *
 *   $path = $this->imageUploader->replace($request->file('image'), 'articles', $article->image);
 */
class ImageUploadService
{
    /**
     * Sisi terpanjang maksimum (px) setelah konversi. Gambar yang lebih
     * besar di-scale down proporsional (aspect ratio tetap terjaga) agar
     * ukuran file tetap ringan.
     */
    protected const MAX_DIMENSION = 1920;

    protected ?ImageManager $manager = null;

    /**
     * Lazy-load driver GD supaya service ini tetap bisa di-resolve oleh
     * container meskipun ekstensi gd/imagick belum terpasang saat boot.
     */
    protected function manager(): ImageManager
    {
        return $this->manager ??= ImageManager::gd();
    }

    /**
     * Simpan file upload ke disk 'public', dikonversi ke WebP (quality 82).
     * Mengembalikan path relatif — persis seperti hasil UploadedFile::store().
     */
    public function store(UploadedFile $file, string $folder, int $quality = 82): string
    {
        $folder = trim($folder, '/');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = (string) Str::uuid() . '.webp';
        $path = "{$folder}/{$filename}";

        // Sudah WebP -> simpan apa adanya, tidak perlu dikonversi ulang.
        if ($extension === 'webp') {
            Storage::disk('public')->putFileAs($folder, $file, $filename);

            return $path;
        }

        try {
            $image = $this->manager()->read($file->getRealPath());

            if ($image->width() > self::MAX_DIMENSION || $image->height() > self::MAX_DIMENSION) {
                $image->scaleDown(self::MAX_DIMENSION, self::MAX_DIMENSION);
            }

            $encoded = $image->toWebp($quality);

            Storage::disk('public')->put($path, (string) $encoded);

            return $path;
        } catch (Throwable $e) {
            // Fallback: kalau konversi gagal (mis. driver gambar tidak
            // tersedia di server), tetap simpan file asli apa adanya
            // supaya fitur upload tidak ikut rusak.
            Log::warning('ImageUploadService: konversi WebP gagal, menyimpan file asli.', [
                'error' => $e->getMessage(),
            ]);

            return $file->store($folder, 'public');
        }
    }

    /**
     * Upload gambar baru sekaligus menghapus gambar lama (jika ada dan
     * bukan URL eksternal, mis. thumbnail YouTube).
     */
    public function replace(UploadedFile $file, string $folder, ?string $oldPath, int $quality = 82): string
    {
        $newPath = $this->store($file, $folder, $quality);

        if ($oldPath && ! Str::startsWith($oldPath, ['http://', 'https://'])) {
            Storage::disk('public')->delete($oldPath);
        }

        return $newPath;
    }
}
