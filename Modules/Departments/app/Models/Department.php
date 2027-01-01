<?php

namespace Modules\Departments\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Companies\Models\Company;
use Modules\Tickets\Models\Ticket;
use Modules\Users\Models\Agent;
use Modules\Users\Models\EmployeeInvitation;
use Modules\Users\Models\InvitationDepartment;

#[Fillable(['company_id', 'assignment_strategy_id', 'name', 'description'])]
class Department extends Model
{
    use HasFactory;

    protected static function newFactory(): \Modules\Departments\Database\Factories\DepartmentFactory
    {
        return \Modules\Departments\Database\Factories\DepartmentFactory::new();
    }
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function assignmentStrategy(): BelongsTo
    {
        return $this->belongsTo(AssignmentStrategy::class);
    }

    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(Agent::class)->using(AgentDepartment::class);
    }

    public function invitations(): BelongsToMany
    {
        return $this->belongsToMany(EmployeeInvitation::class, 'invitation_departments', 'department_id', 'invitation_id')->using(InvitationDepartment::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
