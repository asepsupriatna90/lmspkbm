<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLearningProgressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('learning_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->onDelete('cascade');

            // Polymorphic relationship to different content types
            $table->unsignedBigInteger('material_id')->nullable();
            $table->unsignedBigInteger('video_id')->nullable();
            $table->unsignedBigInteger('assignment_id')->nullable();
            $table->unsignedBigInteger('quiz_id')->nullable();
            $table->unsignedBigInteger('reflection_id')->nullable();

            $table->enum('content_type', ['material', 'video', 'assignment', 'quiz', 'reflection']);
            $table->enum('status', ['not_started', 'in_progress', 'completed', 'failed'])->default('not_started');
            $table->decimal('progress_percentage', 5, 2)->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('time_spent')->default(0); // in seconds
            $table->integer('attempts_count')->default(0);
            $table->decimal('score', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->text('notes')->nullable();
            $table->json('answers')->nullable(); // Store quiz answers, assignment submissions, etc.
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Foreign key constraints for polymorphic relationship
            $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
            $table->foreign('video_id')->references('id')->on('videos')->onDelete('cascade');
            $table->foreign('assignment_id')->references('id')->on('assignments')->onDelete('cascade');
            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');
            $table->foreign('reflection_id')->references('id')->on('reflections')->onDelete('cascade');

            // Indexes
            $table->index('enrollment_id');
            $table->index('material_id');
            $table->index('video_id');
            $table->index('assignment_id');
            $table->index('quiz_id');
            $table->index('reflection_id');
            $table->index(['enrollment_id', 'content_type']);
            $table->index('status');
            $table->index('completed_at');
            $table->index(['enrollment_id', 'status', 'completed_at']);

            // Composite indexes for performance
            $table->index(['enrollment_id', 'material_id', 'status']);
            $table->index(['enrollment_id', 'video_id', 'status']);
            $table->index(['enrollment_id', 'assignment_id', 'status']);
            $table->index(['enrollment_id', 'quiz_id', 'status']);
            $table->index(['enrollment_id', 'reflection_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('learning_progress');
    }
}