<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssessmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->onDelete('cascade');
            $table->foreignId('assessed_by')->constrained('users')->onDelete('cascade'); // tutor or admin
            $table->enum('assessment_type', ['assignment', 'quiz', 'exam', 'reflection', 'final_grade', 'custom'])->default('assignment');
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->decimal('max_score', 5, 2)->default(100);
            $table->decimal('percentage', 5, 2)->nullable(); // calculated percentage
            $table->string('grade')->nullable(); // A, B, C, D, E, F
            $table->text('feedback')->nullable();
            $table->text('strengths')->nullable();
            $table->text('improvements')->nullable();
            $table->enum('status', ['pending', 'graded', 'reviewed', 'finalized'])->default('pending');
            $table->timestamp('graded_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->json('rubric_scores')->nullable(); // detailed rubric breakdown
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['enrollment_id', 'assessment_type']);
            $table->index(['enrollment_id', 'status']);
            $table->index('assessed_by');
            $table->index('assessment_type');
            $table->index('status');
            $table->index('grade');
            $table->index('graded_at');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assessments');
    }
}