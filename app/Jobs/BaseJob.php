<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

abstract class BaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Resolve an active user by id.
     *
     * @param int|null $id
     * @return \App\User|null
     */
    protected function resolveActiveUser(?int $id)
    {
        return \App\Support\UserResolver::active($id);
    }

    /**
     * Guard helper: resolve and return user or null (caller should early return)
     *
     * @param int|null $id
     * @return \App\User|null
     */
    protected function guardUserOrNull(?int $id)
    {
        $user = $this->resolveActiveUser($id);
        return $user;
    }
}
