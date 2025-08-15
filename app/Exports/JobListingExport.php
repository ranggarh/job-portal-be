<?php
namespace App\Exports;

use App\Models\JobListing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class JobListingExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return JobListing::all([
            'id', 'title', 'company_name', 'description', 'requirements', 'salary_range', 'location', 'is_active', 'image_path', 'created_at', 'updated_at'
        ]);
    }

    public function headings(): array
    {
        return [
            'ID', 'Title', 'Company Name', 'Description', 'Requirements', 'Salary Range', 'Location', 'Is Active', 'Image Path', 'Created At', 'Updated At'
        ];
    }
}