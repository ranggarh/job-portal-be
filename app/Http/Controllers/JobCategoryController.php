<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\JobCategoryService;
use Illuminate\Http\Request;

class JobCategoryController extends Controller
{
    protected $service;

    public function __construct(JobCategoryService $service)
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
        return $this->responseJson(200, "List of job categories", $this->service->getAll());
    }

    public function show($id)
    {
        return $this->responseJson(200, "Job category detail", $this->service->getById($id));
    }

    public function store(Request $request)
    {
        if ($request->user()->role->name !== 'Employer') {
            return $this->responseJson(403, 'Access denied', null, 403);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);
        return $this->responseJson(200, "Job category created", $this->service->store($validated), 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);
        return $this->responseJson(200, "Job category updated", $this->service->update($id, $validated));
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return $this->responseJson(200, "Job category deleted");
    }

    public function restore($id)
    {
        $this->service->restore($id);
        return $this->responseJson(200, "Job category restored");
    }
}
