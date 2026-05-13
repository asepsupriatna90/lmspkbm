<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->integer('order')->default(1);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_mandatory')->default(true);
            $table->integer('estimated_duration')->nullable(); // in minutes
            $table->json('learning_objectives')->nullable();
            $table->json('prerequisites')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['classroom_id', 'order']);
            $table->index(['classroom_id', 'status']);
            $table->index('created_by');
            $table->index('status');
            $table->index('published_at');
            $table->index('deleted_at');

            // Unique constraint for order within classroom
            $table->unique(['classroom_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modules');
    }
}