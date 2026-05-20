<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (Schema::hasTable('exam_attempts')) {
            // Canonical create_exam_attempts migration already includes these fields and indexes.
            if (
                Schema::hasColumn('exam_attempts', 'is_processing') &&
                Schema::hasColumn('exam_attempts', 'processed_at') &&
                Schema::hasColumn('exam_attempts', 'submission_hash') &&
                Schema::hasColumn('exam_attempts', 'grading_attempts')
            ) {
                return;
            }

            Schema::table('exam_attempts', function (Blueprint $table) {
                if (! Schema::hasColumn('exam_attempts', 'is_processing')) {
                    $table->boolean('is_processing')->default(false)->after('status');
                    $table->index('is_processing');
                }

                if (! Schema::hasColumn('exam_attempts', 'processed_at')) {
                    $table->timestamp('processed_at')->nullable()->after('is_processing');
                    $table->index('processed_at');
                }

                if (! Schema::hasColumn('exam_attempts', 'submission_hash')) {
                    $table->string('submission_hash')->nullable()->after('processed_at');
                }

                if (! Schema::hasColumn('exam_attempts', 'grading_attempts')) {
                    $table->integer('grading_attempts')->default(0)->after('submission_hash');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('exam_attempts')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                if (Schema::hasColumn('exam_attempts', 'is_processing')) {
                    $table->dropColumn('is_processing');
                }
                if (Schema::hasColumn('exam_attempts', 'processed_at')) {
                    $table->dropColumn('processed_at');
                }
                if (Schema::hasColumn('exam_attempts', 'submission_hash')) {
                    $table->dropColumn('submission_hash');
                }
                if (Schema::hasColumn('exam_attempts', 'grading_attempts')) {
                    $table->dropColumn('grading_attempts');
                }
            });
        }
    }
};
