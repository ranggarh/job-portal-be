<?php
namespace App\Imports;

use App\Models\JobListing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading; // Tambahkan ini

class JobListingImport implements ToModel, WithHeadingRow, ShouldQueue, WithChunkReading // Tambahkan WithChunkReading
{
    public function model(array $row)
    {
        return new JobListing([
            'id' => $row['id'] ?? (string) Str::uuid(),
            'title' => $row['title'],
            'company_name' => $row['company_name'],
            'description' => $row['description'],
            'requirements' => $row['requirements'],
            'salary_range' => $row['salary_range'],
            'location' => $row['location'],
            'is_active' => $row['is_active'],
            'image_path' => $row['image_path'],
        ]);
    }

    // Tambahkan method chunkSize
    public function chunkSize(): int
    {
        return 1000; // atau sesuai kebutuhan
    }
}