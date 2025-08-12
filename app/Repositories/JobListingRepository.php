<?php

namespace App\Repositories;

use App\Models\JobListing;
use Illuminate\Support\Str;

class JobListingRepository
{
    public function all()
    {
        return JobListing::get();
    }

    public function find($id)
    {
        return JobListing::findOrFail($id);
    }

    public function create(array $data)
    {
        $data['id'] = (string) Str::uuid();
        return JobListing::create($data);
    }

    public function update($id, array $data)
    {
        $listing = $this->find($id);
        $listing->update($data);
        return $listing;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function restore($id)
    {
        return JobListing::withTrashed()->findOrFail($id)->restore();
    }
}
