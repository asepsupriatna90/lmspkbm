<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * CANONICAL: Create exam_attempts table (Core CBT structure)
     * 
     * CRITICAL ORDERING:
     * Must run AFTER: exam_sessions
     * Must run BEFORE: exam_answers, exam_temp_answers, exam_logs
     * 
     * Blueprint Reference: docs/MASTER_BLUEPRINT.md - CBT Tables Section
     */
    public function up()
    {
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            
            // Foreign Keys (Core Relationships)
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('token_id')->nullable()->constrained('exam_tokens')->nullOnDelete();
            
            // Attempt Metadata
            $table->string('status')->default('in_progress'); // in_progress, submitted, graded, abandoned
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();
            
            // Timing & Performance Tracking
            $table->integer('time_spent_seconds')->default(0);
            $table->integer('ip_address_hash')->nullable(); // Hash for session validation
            $table->string('browser_fingerprint')->nullable(); // Anti-cheat mechanism
            $table->integer('tab_switches')->default(0); // Track fullscreen exits
            $table->integer('fullscreen_exits')->default(0);
            
            // Scoring (Computed on grading)
            $table->decimal('total_points', 8, 2)->nullable();
            $table->decimal('total_score', 8, 2)->nullable(); // Final grade
            $table->boolean('is_passed')->nullable();
            
            // Processing State (for Queue-based grading)
            $table->boolean('is_processing')->default(false); // Prevents duplicate job dispatch
            $table->timestamp('processed_at')->nullable(); // When grading completed
            $table->string('submission_hash')->nullable(); // Idempotency key
            $table->integer('grading_attempts')->default(0); // Retry counter
            
            // Flags
            $table->boolean('is_sealed')->default(false); // Immutable after submission
            $table->string('seal_reason')->nullable(); // e.g., 'submitted', 'timeout', 'cheating_detected'
            
            // System Fields
            $table->timestamps();
            $table->softDeletes();
            
            // Indices for Query Performance
            $table->index(['exam_session_id', 'student_id']);
            $table->index('status');
            $table->index('started_at');
            $table->index('submitted_at');
            $table->index('is_processing');
            $table->index('processed_at');
            $table->index('is_passed');
            $table->index('created_at');
            $table->index('deleted_at');
            
            // Unique Constraint: One active attempt per student per session
            $table->unique(['exam_session_id', 'student_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_attempts');
    }
};
