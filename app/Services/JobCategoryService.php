<?php

namespace App\Services;

use App\Repositories\JobCategoryRepository;

class JobCategoryService
{
    protected $repo;

    public function __construct(JobCategoryRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return $this->repo->all();
    }

    public function getById($id)
    {
        return $this->repo->find($id);
    }

    public function store(array $data)
    {
        return $this->repo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }

    public function restore($id)
    {
        return $this->repo->restore($id);
    }
}
