<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlignLearningProgressWithModuleTracking extends Migration
{
    public function up()
    {
        Schema::table('learning_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('learning_progress', 'enrollment_id')) {
                $table->foreignId('enrollment_id')->nullable()->after('id')->constrained('enrollments')->nullOnDelete();
            }

            if (!Schema::hasColumn('learning_progress', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('enrollment_id')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('learning_progress', 'module_id')) {
                $table->foreignId('module_id')->nullable()->after('user_id')->constrained('modules')->cascadeOnDelete();
            }

            if (!Schema::hasColumn('learning_progress', 'progress_percentage')) {
                $table->decimal('progress_percentage', 5, 2)->default(0)->after('status');
            }

            if (!Schema::hasColumn('learning_progress', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('progress_percentage');
            }

            if (!Schema::hasColumn('learning_progress', 'time_spent')) {
                $table->integer('time_spent')->default(0)->after('completed_at');
            }

            if (!Schema::hasColumn('learning_progress', 'attempts_count')) {
                $table->integer('attempts_count')->default(0)->after('time_spent');
            }
        });

    }

    public function down()
    {
    }
}
