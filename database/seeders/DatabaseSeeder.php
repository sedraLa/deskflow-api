<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Departments\Database\Seeders\DepartmentsDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DepartmentsDatabaseSeeder::class);

        // For local development only (password: "password")
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@deskflow.test',
            'role' => UserRole::SuperAdmin,
        ]);
    }
}
