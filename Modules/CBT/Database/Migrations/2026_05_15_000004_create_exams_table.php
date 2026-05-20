<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->unsignedInteger('total_score')->default(100);
            $table->unsignedInteger('passing_score')->default(75);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('show_result')->default(true);
            $table->string('status')->default('draft');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['subject_id', 'status']);
            $table->index('deleted_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('exams');
    }
};