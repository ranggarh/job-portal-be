<?php

namespace App\Repositories;

use App\Models\JobCategory;
use Illuminate\Support\Str;

class JobCategoryRepository
{
    public function all()
    {
        return JobCategory::all();
    }

    public function find($id)
    {
        return JobCategory::findOrFail($id);
    }

    public function create(array $data)
    {
        $data['id'] = (string) Str::uuid();
        return JobCategory::create($data);
    }

    public function update($id, array $data)
    {
        $category = $this->find($id);
        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function restore($id)
    {
        return JobCategory::withTrashed()->findOrFail($id)->restore();
    }
}
