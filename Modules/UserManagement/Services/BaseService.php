<?php

namespace Modules\UserManagement\Services;

abstract class BaseService
{
    protected $repository;

    public function all()
    {
        if (isset($this->repository) && method_exists($this->repository, 'all')) {
            return $this->repository->all();
        }

        return null;
    }

    public function find($id)
    {
        if (isset($this->repository) && method_exists($this->repository, 'find')) {
            return $this->repository->find($id);
        }

        return null;
    }
}


