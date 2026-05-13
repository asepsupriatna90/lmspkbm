<?php

namespace Modules\Academic\Services;

abstract class BaseService
{
    // Optional repository property for backward compatibility with older services.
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


