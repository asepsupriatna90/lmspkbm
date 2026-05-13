<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReflectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reflections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('prompt'); // Reflection question/prompt
            $table->text('description')->nullable();
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->enum('reflection_type', ['text', 'rating', 'multiple_choice', 'mixed'])->default('text');
            $table->json('reflection_options')->nullable(); // For multiple choice or rating options
            $table->boolean('is_mandatory')->default(true);
            $table->integer('word_limit')->nullable();
            $table->text('guidelines')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('module_id');
            $table->index('reflection_type');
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
        Schema::dropIfExists('reflections');
    }
}