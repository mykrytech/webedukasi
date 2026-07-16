<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('quiz_category_id')->constrained('quiz_categories')->cascadeOnDelete();
            $table->string('participant_name');
            $table->string('school_name')->nullable();
            $table->unsignedInteger('total_questions');
            $table->unsignedInteger('correct_answers');
            $table->unsignedInteger('wrong_answers');
            $table->decimal('score', 5, 2);
            $table->unsignedInteger('time_taken')->comment('detik');
            $table->string('badge')->nullable();
            $table->json('answers_detail')->nullable()->comment('detail jawaban untuk review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_results');
    }
};
