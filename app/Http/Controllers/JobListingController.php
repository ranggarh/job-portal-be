<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\JobListingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Exports\JobListingExport;
use App\Imports\JobListingImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class JobListingController extends Controller
{
    protected $service;

    public function __construct(JobListingService $service)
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
        return $this->responseJson(200, "Job listing successfully loaded", $this->service->getAll());
    }

    public function show($id)
    {
        return $this->responseJson(200, "Job listing detail successfully loaded", $this->service->getById($id));
    }

    public function store(Request $request)
    {
        Log::info('JobListingController@store called', [
            'user_id' => optional($request->user())->id,
            'role' => optional(optional($request->user())->role)->name,
            'request_data' => $request->all(),
            'files' => $request->allFiles(),
        ]);
        if ($request->user()->role->name !== 'Employer') {
            return $this->responseJson(403, 'Access denied', null, 403);
        }
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'company_name' => 'required|string|max:150',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary_range' => 'nullable|string|max:50',
            'location' => 'required|string|max:150',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        return $this->responseJson(
            200,
            "Job listing created",
            $this->service->store($validated, $request->file('image')),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'company_name' => 'required|string|max:150',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary_range' => 'nullable|string|max:50',
            'location' => 'required|string|max:150',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        return $this->responseJson(
            200,
            "Job listing updated",
            $this->service->update($id, $validated, $request->file('image'))
        );
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return $this->responseJson(200, "Job listing deleted");
    }

    public function restore($id)
    {
        $this->service->restore($id);
        return $this->responseJson(200, "Job listing restored");
    }

    public function auditTrail($id)
    {
        $jobListing = \App\Models\JobListing::findOrFail($id);
        $audits = $jobListing->audits()->with('user')->latest()->get();

        // Format sesuai kebutuhan frontend
        $history = $audits->map(function ($audit) {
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

    public function exportExcel(Request $request)
    {
        $fileName = 'job-list-' . now()->format('Ymd_His') . '-' . $request->user()->id . '.xlsx';
        Excel::queue(new JobListingExport, $fileName, 'public')
            ->chain([]);

        return response()->json([
            'status' => 200,
            'message' => 'Export job listings is being processed in the background. Download will be available soon.',
            'file' => $fileName
        ]);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls'
        ]);
        $file = $request->file('file');

        Excel::queueImport(new JobListingImport, $file);

        return response()->json([
            'status' => 200,
            'message' => 'Import job listings is being processed in the background.'
        ]);
    }
}
