<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassroomSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('classroom_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('tutor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('weekly_hours')->default(1);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->json('schedule')->nullable(); // Weekly schedule data
            $table->json('metadata')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['classroom_id', 'subject_id']);
            $table->index('tutor_id');
            $table->index('status');

            // Unique constraint
            $table->unique(['classroom_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('classroom_subjects');
    }
}