<?php

namespace Modules\LMS\Policies;

use App\User;
use Modules\LMS\Models\Material;

class MaterialPolicy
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

    public function update(User $user, Material $material): bool
    {
        return $user->role === 'admin' || $user->role === 'tutor';
    }

    public function delete(User $user, Material $material): bool
    {
        return $user->role === 'admin';
    }
}