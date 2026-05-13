<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTutor(): bool
    {
        return $this->role === 'tutor';
    }

    public function isPengawas(): bool
    {
        return $this->role === 'pengawas';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function isActive(): bool
    {
        return $this->status;
    }

    public function dashboardRouteName(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }

        if ($this->isTutor()) {
            return 'tutor.dashboard';
        }

        if ($this->isPengawas()) {
            return 'pengawas.dashboard';
        }

        return 'siswa.dashboard';
    }
}
