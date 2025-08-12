<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Administrator')->first();
        $employerRole = Role::where('name', 'Employer')->first();
        $seekerRole = Role::where('name', 'Job Seeker')->first();

        User::create([
            'id' => (string) Str::uuid(),
            'role_id' => $adminRole->id,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'role_id' => $employerRole->id,
            'name' => 'Employer User',
            'email' => 'employer@example.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'role_id' => $seekerRole->id,
            'name' => 'Job Seeker User',
            'email' => 'seeker@example.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);
    }
}
