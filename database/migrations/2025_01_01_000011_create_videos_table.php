<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('youtube_url');
            $table->string('youtube_id', 50);
            $table->string('thumbnail')->nullable();
            $table->enum('category', ['organik', 'anorganik', 'b3', 'residu', '3r', 'cara_memilah', 'umum'])->index();
            $table->text('description')->nullable();
            $table->unsignedInteger('duration')->nullable()->comment('durasi dalam detik');
            $table->unsignedBigInteger('views')->default(0);
            $table->boolean('is_published')->default(true);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
