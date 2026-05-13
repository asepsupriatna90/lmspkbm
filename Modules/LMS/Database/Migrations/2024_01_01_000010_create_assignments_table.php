<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('instructions')->nullable();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['text', 'file', 'link', 'mixed'])->default('text');
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamp('due_date')->nullable();
            $table->integer('max_score')->default(100);
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('allow_late_submission')->default(false);
            $table->decimal('late_penalty_percentage', 5, 2)->default(0);
            $table->json('allowed_file_types')->nullable();
            $table->integer('max_file_size')->nullable(); // in KB
            $table->json('rubrics')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['module_id', 'status']);
            $table->index('created_by');
            $table->index('due_date');
            $table->index('type');
            $table->index('published_at');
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
        Schema::dropIfExists('assignments');
    }
}