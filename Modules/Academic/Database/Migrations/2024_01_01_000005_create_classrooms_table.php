<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClassroomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // e.g., "Kelas Paket A Semester 1"
            $table->string('kode')->unique(); // e.g., "A1-2024"
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->onDelete('cascade');
            $table->foreignId('semester_id')->constrained('semesters')->onDelete('cascade');
            $table->foreignId('paket_id')->constrained('pakets')->onDelete('cascade');
            $table->foreignId('tutor_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['draft', 'active', 'completed', 'archived'])->default('draft');
            $table->integer('kapasitas')->default(30);
            $table->text('description')->nullable();
            $table->json('schedule')->nullable(); // Class schedule
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['tahun_ajaran_id', 'semester_id', 'paket_id']);
            $table->index('tutor_id');
            $table->index('status');
            $table->index('kode');
            $table->index('deleted_at');

            // Unique constraint for academic combination
            $table->unique(['tahun_ajaran_id', 'semester_id', 'paket_id', 'tutor_id'], 'unique_classroom_combination');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('classrooms');
    }
}