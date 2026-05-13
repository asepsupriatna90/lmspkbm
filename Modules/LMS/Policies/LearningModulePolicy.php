<?php

namespace Modules\LMS\Policies;

use App\User;
use Modules\LMS\Models\LearningModule;

class LearningModulePolicy
{
    public function before(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'tutor';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'tutor';
    }

    public function update(User $user, LearningModule $module): bool
    {
        return $user->role === 'admin' || $user->role === 'tutor';
    }

    public function delete(User $user, LearningModule $module): bool
    {
        return $user->role === 'admin';
    }
}