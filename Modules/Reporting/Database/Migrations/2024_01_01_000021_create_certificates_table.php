<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number')->unique();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('issued_by')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('certificate_type', ['completion', 'achievement', 'participation', 'excellence', 'custom'])->default('completion');
            $table->date('issue_date');
            $table->date('expiry_date')->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->text('achievements')->nullable(); // JSON string of achievements
            $table->string('template_path')->nullable(); // Path to certificate template
            $table->string('file_path')->nullable(); // Path to generated certificate file
            $table->enum('status', ['draft', 'issued', 'revoked', 'expired'])->default('draft');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('certificate_number');
            $table->index(['student_id', 'classroom_id']);
            $table->index('issued_by');
            $table->index('certificate_type');
            $table->index('status');
            $table->index('issue_date');
            $table->index('expiry_date');
            $table->index('issued_at');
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
        Schema::dropIfExists('certificates');
    }
}