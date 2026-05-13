<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('report_type', ['student_progress', 'class_performance', 'exam_results', 'attendance', 'completion_rates', 'custom'])->default('student_progress');
            $table->enum('period', ['daily', 'weekly', 'monthly', 'quarterly', 'semesterly', 'yearly', 'custom'])->default('monthly');
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('generated_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->json('filters')->nullable(); // Store filter criteria
            $table->json('data')->nullable(); // Store report data
            $table->string('file_path')->nullable(); // Path to generated report file
            $table->enum('format', ['pdf', 'excel', 'csv', 'json'])->default('pdf');
            $table->enum('status', ['generating', 'completed', 'failed'])->default('generating');
            $table->timestamp('generated_at')->nullable();
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['report_type', 'period']);
            $table->index(['start_date', 'end_date']);
            $table->index('generated_by');
            $table->index('classroom_id');
            $table->index('student_id');
            $table->index('status');
            $table->index('generated_at');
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
        Schema::dropIfExists('reports');
    }
}