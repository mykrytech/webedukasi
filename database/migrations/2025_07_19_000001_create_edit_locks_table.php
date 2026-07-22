<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel generik untuk "soft lock" (pessimistic lock) lintas modul admin.
     * Satu baris = satu record yang sedang dibuka form edit-nya oleh seorang
     * admin. lockable_type memakai kunci pendek (bukan nama class Eloquent)
     * agar tervalidasi lewat whitelist di HandlesConcurrentEditing dan tidak
     * bisa dipakai untuk menebak/menyerang tipe model sembarangan dari sisi
     * client (lihat app/Http/Controllers/Concerns/HandlesConcurrentEditing.php).
     */
    public function up(): void
    {
        Schema::create('edit_locks', function (Blueprint $table) {
            $table->id();
            $table->string('lockable_type', 40);
            $table->unsignedBigInteger('lockable_id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('locked_at');
            $table->dateTime('expires_at');
            $table->timestamps();

            $table->unique(['lockable_type', 'lockable_id']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edit_locks');
    }
};
