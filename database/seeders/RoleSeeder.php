<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            [
                'id' => 1,
                'name' => 'Administrator',
                'description' => 'Full access to all features',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'name' => 'Employer',
                'description' => 'Can post and manage job listings',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'name' => 'Job Seeker',
                'description' => 'Can search and apply for jobs',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
