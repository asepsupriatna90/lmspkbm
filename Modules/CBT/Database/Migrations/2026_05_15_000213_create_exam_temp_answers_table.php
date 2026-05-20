<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('exam_temp_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->constrained('exam_attempts')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->text('student_answer')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('saved_at')->nullable();
            $table->timestamps();

            $table->unique(['exam_attempt_id', 'question_id'], 'temp_answer_attempt_question_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_temp_answers');
    }
};
