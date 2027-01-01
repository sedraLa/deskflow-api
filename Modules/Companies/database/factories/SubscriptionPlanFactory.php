<?php

namespace Modules\Companies\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Companies\Models\SubscriptionPlan;

/**
 * @extends Factory<SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    public function definition(): array
    {
        return [
            'name'                  => fake()->words(2, true),
            'employee_limit'        => 50,
            'monthly_ticket_limit'  => 1000,
            'attachment_limit_mb'   => 25,
            'public_api_access'     => false,
            'api_rate_limit'        => 0,
        ];
    }
}
