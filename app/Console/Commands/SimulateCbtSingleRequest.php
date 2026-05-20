<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

class SimulateCbtSingleRequest extends Command
{
    protected $signature = 'simulate:cbt-single {--attempt_id=}';
    protected $description = 'Single submit invocation for internal parallel simulation';

    public function handle()
    {
        $attemptId = $this->option('attempt_id');
        if (! $attemptId) {
            $this->error('attempt_id required');
            return 1;
        }

        // Create a fake request and dispatch through router to hit controller
        $req = HttpRequest::create("/cbt/attempts/{$attemptId}/submit", 'POST', []);
        // set a user context (first active user)
        $user = \App\User::where('status', true)->first();
        if ($user) {
            $resolved = \App\Support\UserResolver::active($user->id);
            if ($resolved) {
                $req->setUserResolver(function () use ($resolved) {
                    return $resolved;
                });
            }
        }

        try {
            $resp = app('router')->dispatch($req);
        } catch (\Throwable $e) {
            // ignore
        }

        return 0;
    }
}
