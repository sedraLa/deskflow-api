<?php

namespace Modules\Departments\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Companies\Models\Company;
use Modules\Departments\Models\AssignmentStrategy;
use Modules\Departments\Models\Department;

/**
 * @extends Factory<Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        return [
            'company_id'             => Company::factory(),
            'assignment_strategy_id' => fn () => AssignmentStrategy::firstOrCreate(
                ['code' => 'none'],
                ['name' => 'None', 'is_active' => true]
            )->id,
            'name'        => fake()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }
}
