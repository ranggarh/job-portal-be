<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    public function all()
    {
        return User::with('role')->get();
    }

    public function find($id)
    {
        return User::with('role')->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['id'] = (string) Str::uuid();
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    public function update($id, array $data)
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user = $this->find($id);
        $user->update($data);
        return $user;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function restore($id)
    {
        return User::withTrashed()->findOrFail($id)->restore();
    }
}
