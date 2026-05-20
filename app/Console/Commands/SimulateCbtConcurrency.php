<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use GuzzleHttp\Pool;
use GuzzleHttp\Promise;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Route;

class SimulateCbtConcurrency extends Command
{
    protected $signature = 'simulate:cbt {--attempt_id=} {--concurrency=10} {--requests=10} {--internal}';

    protected $description = 'Simulate CBT concurrency scenarios against submit endpoint';

    public function handle()
    {
        $attemptId = $this->option('attempt_id');
        $concurrency = (int) $this->option('concurrency');
        $requests = (int) $this->option('requests');
        $internal = (bool) $this->option('internal');

        if (! $attemptId) {
            // create a demo attempt
            $examExists = DB::getSchemaBuilder()->hasTable('exams');
            $examId = $examExists ? DB::table('exams')->value('id') : null;
            $studentId = \App\User::where('status', true)->value('id') ?? 1;

            if (! $examId) {
                // If exams table missing, temporarily disable foreign keys to insert an attempt for simulation
                try {
                    DB::statement('PRAGMA foreign_keys = OFF');
                } catch (\Throwable $_) {}
                $examId = 1;
            }

            $attemptId = DB::table('exam_attempts')->insertGetId([
                'exam_id' => $examId,
                'student_id' => $studentId,
                'started_at' => now(),
                'status' => 'in_progress',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! $examExists) {
                try { DB::statement('PRAGMA foreign_keys = ON'); } catch (\Throwable $_) {}
            }

            $this->info("Created demo attempt: $attemptId");
        }

        $this->info("Simulating $concurrency concurrent clients, $requests requests each, target attempt $attemptId (internal={$internal})");

        $results = [];

        if ($internal) {
            // Dispatch requests internally via router in parallel using multiple processes
            $pool = [];
            $artisan = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(base_path('artisan')) . ' simulate:cbt-single --attempt_id=' . (int)$attemptId;
            for ($i = 0; $i < $concurrency * $requests; $i++) {
                // start process detached
                $cmd = $artisan . ' > NUL 2>&1';
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    pclose(popen('start /B ' . $cmd, 'r'));
                } else {
                    pclose(popen($cmd . ' &', 'r'));
                }
            }

            $this->info('Dispatched internal parallel processes.');
            $this->info('Allow some time for processing, then inspect DB.');
            return 0;
        }

        // External HTTP mode — requires app server running (php artisan serve)
        $client = new Client(['base_uri' => 'http://127.0.0.1:8000', 'timeout' => 10]);

        $requestsTotal = $concurrency * $requests;

        $this->info("Sending $requestsTotal HTTP POST requests to /cbt/attempts/{$attemptId}/submit");

        $promises = [];
        for ($i = 0; $i < $requestsTotal; $i++) {
            $promises[] = $client->postAsync("/cbt/attempts/{$attemptId}/submit", ['form_params' => []]);
        }

        $responses = Promise\Utils::settle($promises)->wait();

        $success = 0; $conflict = 0; $errors = 0;
        foreach ($responses as $r) {
            if ($r['state'] === 'fulfilled') {
                $status = $r['value']->getStatusCode();
                if ($status === 200) $success++; elseif ($status === 409) $conflict++; else $errors++;
            } else {
                $errors++;
            }
        }

        $answers = DB::table('exam_answers')->where('exam_attempt_id', $attemptId)->count();
        $attempt = DB::table('exam_attempts')->where('id', $attemptId)->first();

        $this->info("Results: success={$success}, conflict={$conflict}, errors={$errors}");
        $this->info("DB: exam_answers={$answers}, attempt_status={$attempt->status}, submission_hash={$attempt->submission_hash}");

        return 0;
    }
}
