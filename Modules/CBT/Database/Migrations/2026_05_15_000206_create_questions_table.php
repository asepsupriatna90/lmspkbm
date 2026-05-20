<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text');
            $table->text('explanation')->nullable();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->enum('question_type', ['multiple_choice', 'true_false', 'essay', 'matching', 'ordering'])->default('multiple_choice');
            $table->enum('difficulty_level', ['easy', 'medium', 'hard'])->default('medium');
            $table->integer('order')->default(1);
            $table->decimal('points', 5, 2)->default(1.00);
            $table->boolean('is_mandatory')->default(true);
            $table->integer('time_limit')->nullable();
            $table->json('correct_answer')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['exam_id', 'order']);
            $table->index('created_by');
            $table->index('question_type');
            $table->index('difficulty_level');
            $table->index('deleted_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
};
