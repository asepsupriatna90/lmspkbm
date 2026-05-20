<?php

namespace App\Traits;

use App\Support\UserResolver;

trait ResolvesActiveUser
{
    protected function resolveActiveUserById(?int $id)
    {
        return UserResolver::active($id);
    }

    protected function resolveActiveUserFromRequest($request)
    {
        $user = $request->user();
        if ($user && method_exists($user, 'trashed') && $user->trashed()) {
            return null;
        }

        if ($user && method_exists($user, 'isActive') && ! $user->isActive()) {
            return null;
        }

        return $user;
    }
}
