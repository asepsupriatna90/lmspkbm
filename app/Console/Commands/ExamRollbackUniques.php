<?php
// app/Console/Commands/ExamRollbackUniques.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ExamRollbackUniques extends Command
{
    protected $signature = 'exam:rollback-uniques';
    protected $description = 'Rollback unique constraints on exam tables (safe rollback)';

    public function handle()
    {
        $this->info('Validating before rollback...');
        // Check if constraints exist
        $rollback = false;
        if (Schema::hasTable('exam_answers')) {
            Schema::table('exam_answers', function (Blueprint $table) use (&$rollback) {
                try {
                    $table->dropUnique('exam_answers_attempt_question_unique');
                    $rollback = true;
                    $this->info('Dropped unique constraint on exam_answers (exam_attempt_id, question_id)');
                } catch (\Throwable $e) {
                    $this->warn('Constraint not found or already dropped: exam_answers_attempt_question_unique');
                }
            });
        }
        if (Schema::hasTable('exam_attempts')) {
            Schema::table('exam_attempts', function (Blueprint $table) use (&$rollback) {
                try {
                    $table->dropUnique('exam_attempts_submission_hash_unique');
                    $rollback = true;
                    $this->info('Dropped unique constraint on exam_attempts (submission_hash)');
                } catch (\Throwable $e) {
                    $this->warn('Constraint not found or already dropped: exam_attempts_submission_hash_unique');
                }
            });
        }
        if ($rollback) {
            $this->info('Rollback complete.');
            return 0;
        } else {
            $this->warn('No constraints to rollback.');
            return 1;
        }
    }
}
