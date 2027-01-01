<?php

namespace Modules\Companies\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Companies\Models\Company;
use Modules\Companies\Models\SubscriptionPlan;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name'                 => fake()->company(),
            'email'                => fake()->unique()->companyEmail(),
            'timezone'             => 'UTC',
            'status'               => 'active',
            'subscription_plan_id' => SubscriptionPlan::factory(),
        ];
    }
}
