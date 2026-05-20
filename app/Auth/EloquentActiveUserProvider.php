<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class EloquentActiveUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by their unique identifier ensuring they're active.
     */
    public function retrieveById($identifier)
    {
        $model = $this->createModel();
        $query = $model->newQuery()->where($model->getAuthIdentifierName(), $identifier)->where('status', true);

        // Ensure soft-deleted users are excluded even if model uses SoftDeletes.
        if (method_exists($model, 'getQualifiedDeletedAtColumn')) {
            $query->whereNull($model->getQualifiedDeletedAtColumn());
        }

        return $query->first();
    }

    /**
     * Retrieve a user by their unique token (remember token) ensuring they're active.
     */
    public function retrieveByToken($identifier, $token)
    {
        $model = $this->createModel();
        $query = $model->newQuery()
            ->where($model->getAuthIdentifierName(), $identifier)
            ->where($model->getRememberTokenName(), $token)
            ->where('status', true);

        // Ensure soft-deleted users are excluded even if model uses SoftDeletes.
        if (method_exists($model, 'getQualifiedDeletedAtColumn')) {
            $query->whereNull($model->getQualifiedDeletedAtColumn());
        }

        return $query->first();
    }

    /**
     * Retrieve a user by the given credentials ensuring they're active.
     */
    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials)) {
            return;
        }

        $model = $this->createModel();
        $query = $model->newQuery();

        foreach ($credentials as $key => $value) {
            if (str_contains($key, 'password')) {
                continue;
            }

            $query->where($key, $value);
        }

        $query->where('status', true);

        // Ensure soft-deleted users are excluded even if model uses SoftDeletes.
        if (method_exists($model, 'getQualifiedDeletedAtColumn')) {
            $query->whereNull($model->getQualifiedDeletedAtColumn());
        }

        return $query->first();
    }

    /**
     * Validate a user instance against the given credentials.
     */
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // Ensure the user is active as an additional safety.
        if (method_exists($user, 'isActive') && ! $user->isActive()) {
            return false;
        }

        return parent::validateCredentials($user, $credentials);
    }
}
