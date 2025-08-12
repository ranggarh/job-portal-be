<?php

namespace App\Services;

use App\Repositories\ApplicationRepository;

class ApplicationService
{
    protected $repo;

    public function __construct(ApplicationRepository $repo)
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

    public function store(array $data, $cv = null)
    {
        if ($cv) {
            $path = $cv->store('applications/cv', 'public');
            $data['cv_path'] = $path;
        }
        return $this->repo->create($data);
    }

    public function update($id, array $data, $cv = null)
    {
        if ($cv) {
            $path = $cv->store('applications/cv', 'public');
            $data['cv_path'] = $path;
        }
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
