<?php

namespace App\Support;

use App\User;

class UserResolver
{
    /**
     * Return active (non-trashed) user by id or null.
     */
    public static function active(?int $id): ?User
    {
        if (! $id) {
            return null;
        }

        // User model uses SoftDeletes; default queries exclude trashed.
        $user = User::where('id', $id)->where('status', true)->first();

        return $user ?: null;
    }
}
