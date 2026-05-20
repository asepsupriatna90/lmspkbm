<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tutors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nip')->nullable();
            $table->string('dapodik_id')->nullable();
            $table->string('subject_specialty')->nullable();
            $table->enum('certification_status', ['belum', 'tersertifikasi'])->default('belum');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('user_id');
            $table->index('nip');
            $table->index('dapodik_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tutors');
    }
};