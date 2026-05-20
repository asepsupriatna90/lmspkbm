<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

return new class extends Migration {
    public function up()
    {
        try {
            if (Schema::hasTable('exam_temp_answers')) {
                Schema::table('exam_temp_answers', function (Blueprint $table) {
                    $table->index(['exam_attempt_id', 'question_id'], 'idx_exam_temp_answers_attempt_question');
                });
            }

            if (Schema::hasTable('exam_answers')) {
                Schema::table('exam_answers', function (Blueprint $table) {
                    $table->index(['exam_attempt_id'], 'idx_exam_answers_attempt');
                });
            }

            if (Schema::hasTable('exam_logs')) {
                Schema::table('exam_logs', function (Blueprint $table) {
                    $table->index(['exam_attempt_id', 'created_at'], 'idx_exam_logs_attempt_created');
                });
            }

            if (Schema::hasTable('licenses')) {
                Schema::table('licenses', function (Blueprint $table) {
                    $table->index(['domain'], 'idx_licenses_domain');
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Index creation skipped or failed: ' . $e->getMessage());
        }
    }

    public function down()
    {
        try {
            if (Schema::hasTable('exam_temp_answers')) {
                Schema::table('exam_temp_answers', function (Blueprint $table) {
                    $table->dropIndex('idx_exam_temp_answers_attempt_question');
                });
            }

            if (Schema::hasTable('exam_answers')) {
                Schema::table('exam_answers', function (Blueprint $table) {
                    $table->dropIndex('idx_exam_answers_attempt');
                });
            }

            if (Schema::hasTable('exam_logs')) {
                Schema::table('exam_logs', function (Blueprint $table) {
                    $table->dropIndex('idx_exam_logs_attempt_created');
                });
            }

            if (Schema::hasTable('licenses')) {
                Schema::table('licenses', function (Blueprint $table) {
                    $table->dropIndex('idx_licenses_domain');
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Index drop skipped or failed: ' . $e->getMessage());
        }
    }
};
