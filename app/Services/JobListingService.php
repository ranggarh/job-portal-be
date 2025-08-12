<?php

namespace App\Services;

use App\Repositories\JobListingRepository;
use Illuminate\Support\Facades\Storage;

class JobListingService
{
    protected $repo;

    public function __construct(JobListingRepository $repo)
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

    public function store(array $data, $image = null)
    {
        if ($image) {
            $path = $image->store('job-listings', 'public');
            $data['image_path'] = $path;
        }
        return $this->repo->create($data);
    }

    public function update($id, array $data, $image = null)
    {
        if ($image) {
            $path = $image->store('job-listings', 'public');
            $data['image_path'] = $path;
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
