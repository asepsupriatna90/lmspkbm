<?php

namespace Modules\LMS\Policies;

use App\User;
use Modules\LMS\Models\Assignment;

class AssignmentPolicy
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

    public function update(User $user, Assignment $assignment): bool
    {
        return $user->role === 'admin' || $user->role === 'tutor';
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $user->role === 'admin';
    }

    public function submit(User $user, Assignment $assignment): bool
    {
        return $user->role === 'siswa' && $assignment->status === 'published';
    }
}