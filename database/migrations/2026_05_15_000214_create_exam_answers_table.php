<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Create exam_answers table - FINAL SUBMITTED ANSWERS
     * 
     * CRITICAL ORDERING:
     * Must run AFTER: exam_attempts, exam_questions
     * 
     * FLOW: Auto-save writes to exam_temp_answers → Final submit via Queue moves to exam_answers + computes score
     */
    public function up()
    {
        Schema::create('exam_answers', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys
            $table->foreignId('exam_attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            
            // Answer Content
            $table->text('student_answer')->nullable();
            $table->text('correct_answer')->nullable(); // For reference, should be set on grading
            
            // Scoring
            $table->boolean('is_correct')->default(false);
            $table->decimal('points_earned', 8, 2)->default(0);
            $table->decimal('max_points', 8, 2)->default(0);
            
            // Timing
            $table->integer('time_spent_seconds')->default(0); // Time spent on this question
            
            // Metadata
            $table->json('metadata')->nullable(); // e.g., {"client_timestamp": "...", "attempt_count": 2}
            
            // Grading Details
            $table->string('grading_status')->default('pending'); // pending, auto_graded, manual_grading, graded
            $table->text('grading_notes')->nullable(); // For essay/manual grading comments
            
            $table->timestamps();
            $table->softDeletes();

            // Indices
            $table->index(['exam_attempt_id', 'question_id']);
            $table->index('is_correct');
            $table->index('grading_status');
            $table->index('created_at');
            
            // Unique: One answer per question per attempt
            $table->unique(['exam_attempt_id', 'question_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_answers');
    }
};