<?php

namespace Modules\Tickets\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Companies\Models\Company;
use Modules\Departments\Models\Department;
use Modules\Tickets\Models\Ticket;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'company_id'    => Company::factory(),
            'customer_id'   => User::factory(),
            'department_id' => Department::factory(),
            'ticket_number' => 'TKT-' . strtoupper(substr(md5(uniqid('', true)), 0, 8)),
            'subject'       => fake()->sentence(5),
            'description'   => fake()->paragraph(),
            'status'        => 'open',
            'priority'      => 'medium',
        ];
    }
}
