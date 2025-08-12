<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ApplicationService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    protected $service;

    public function __construct(ApplicationService $service)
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
        return $this->responseJson(200, "List of applications", $this->service->getAll());
    }

    public function show($id)
    {
        return $this->responseJson(200, "Application detail", $this->service->getById($id));
    }

    public function store(Request $request)
    {
        if ($request->user()->role->name !== 'Job Seeker') {
            return $this->responseJson(403, 'Access denied', null, 403);
        }
        $validated = $request->validate([
            'job_listing_id' => 'required|uuid|exists:job_listings,id',
            'user_id' => 'required|uuid|exists:users,id',
            'cover_letter' => 'nullable|string',
            'status' => 'nullable|string|in:pending,reviewed,accepted,rejected',
            'cv' => 'nullable|mimes:pdf|max:2048'
        ]);

        return $this->responseJson(200, "Application created",
            $this->service->store($validated, $request->file('cv')),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'job_listing_id' => 'required|uuid|exists:job_listings,id',
            'user_id' => 'required|uuid|exists:users,id',
            'cover_letter' => 'nullable|string',
            'status' => 'nullable|string|in:pending,reviewed,accepted,rejected',
            'cv' => 'nullable|mimes:pdf|max:2048'
        ]);

        return $this->responseJson(200, "Application updated",
            $this->service->update($id, $validated, $request->file('cv'))
        );
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return $this->responseJson(200, "Application deleted");
    }

    public function restore($id)
    {
        $this->service->restore($id);
        return $this->responseJson(200, "Application restored");
    }

    public function auditTrail($id)
    {
        $application = \App\Models\Application::findOrFail($id);
        $audits = $application->audits()->with('user')->latest()->get();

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
