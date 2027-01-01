<?php

namespace Modules\Departments\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Departments\Models\AssignmentStrategy;

class DepartmentsDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['round_robin' => 'Round Robin', 'least_busy' => 'Least Busy', 'none' => 'None'] as $code => $name) {
            AssignmentStrategy::firstOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
