<?php

namespace App\Repositories;

use App\Models\Role;
use Illuminate\Support\Str;

class RoleRepository
{
    public function all()
    {
        return Role::all();
    }

    public function find($id)
    {
        return Role::findOrFail($id);
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function update($id, array $data)
    {
        $role = $this->find($id);
        $role->update($data);
        return $role;
    }

    public function delete($id)
    {
        return $this->find($id)->delete(); 
    }

    public function restore($id)
    {
        return Role::withTrashed()->findOrFail($id)->restore();
    }
}
