<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->onDelete('cascade');
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->integer('attempt_number')->default(1);
            $table->json('student_answer')->nullable(); // Store student's answer
            $table->boolean('is_correct')->nullable();
            $table->decimal('points_earned', 5, 2)->default(0);
            $table->integer('time_spent')->nullable(); // in seconds
            $table->timestamp('answered_at')->nullable();
            $table->text('feedback')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['enrollment_id', 'exam_id']);
            $table->index(['enrollment_id', 'exam_id', 'attempt_number']);
            $table->index('question_id');
            $table->index('is_correct');
            $table->index('answered_at');

            // Unique constraint for enrollment-exam-question-attempt combination
            $table->unique(['enrollment_id', 'exam_id', 'question_id', 'attempt_number'], 'unique_exam_result');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exam_results');
    }
}