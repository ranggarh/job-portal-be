<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    protected function responseJson($status, $message, $data = null, $code = 200)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    public function index()
    {
        return $this->responseJson(200, "List of users", $this->service->getAll());
    }

    public function show($id)
    {
        return $this->responseJson(200, "User detail", $this->service->getById($id));
    }

    public function store(Request $request)
    {
        if ($request->user()->role->name !== 'Administrator') {
            return $this->responseJson(403, 'Access denied', null, 403);
        }

        $validated = $request->validate([
            'role_id' => 'required|string|exists:roles,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'is_active' => 'boolean'
        ]);
        return $this->responseJson(200, "User created", $this->service->store($validated), 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'role_id' => 'required|string|exists:roles,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'password' => 'nullable|string|min:6',
            'is_active' => 'boolean'
        ]);
        return $this->responseJson(200, "User updated", $this->service->update($id, $validated));
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return $this->responseJson(200, "User deleted");
    }

    public function restore($id)
    {
        $this->service->restore($id);
        return $this->responseJson(200, "User restored");
    }

    public function auditTrail($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $audits = $user->audits()->with('user')->latest()->get();

        // Format sesuai kebutuhan frontend
        $history = $audits->map(function($audit) {
            return [
                'date' => $audit->created_at->format('Y-m-d H:i:s'),
                'action' => ucfirst($audit->event), 
                'user' => optional($audit->user)->name ?? '-',
                'note' => $audit->getMetadata()['tags'] ?? '',
                'old_values' => $audit->old_values,
                'new_values' => $audit->new_values,
            ];
        });

        return response()->json([
            'status' => 200,
            'message' => 'Audit trail loaded',
            'data' => $history
        ]);
    }
}
