<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->nullable()->constrained('exams')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('question_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('exam_id');
            $table->index('deleted_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('question_banks');
    }
};