<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('usage_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('license_id')->constrained('licenses')->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedInteger('student_count')->default(0);
            $table->unsignedInteger('tutor_count')->default(0);
            $table->unsignedBigInteger('storage_used_mb')->default(0);
            $table->unsignedInteger('exam_sessions_count')->default(0);
            $table->unsignedInteger('api_calls_count')->default(0);
            $table->timestamps();

            $table->unique(['license_id', 'period_start', 'period_end'], 'usage_tracking_license_period_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('usage_tracking');
    }
};