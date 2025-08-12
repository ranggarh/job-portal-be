<?php

namespace App\Repositories;

use App\Models\Application;
use Illuminate\Support\Str;

class ApplicationRepository
{
    public function all()
    {
        return Application::with(['jobListing', 'user'])->get();
    }

    public function find($id)
    {
        return Application::with(['jobListing', 'user'])->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['id'] = (string) Str::uuid();
        return Application::create($data);
    }

    public function update($id, array $data)
    {
        $app = $this->find($id);
        $app->update($data);
        return $app;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function restore($id)
    {
        return Application::withTrashed()->findOrFail($id)->restore();
    }
}
