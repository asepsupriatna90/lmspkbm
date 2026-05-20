<?php

namespace Modules\SystemUpdate\Policies;

use App\User;
use App\Services\LayoutService;

class SystemUpdatePolicy
{
    /**
     * Determine whether the user can manage system updates.
     */
    public function manage(?User $user): bool
    {
        return LayoutService::userHasRole('admin', $user);
    }
}
