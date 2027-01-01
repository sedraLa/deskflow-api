<?php

namespace Modules\Departments\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Modules\Users\Models\Agent;

#[Table('agent_department')]
#[Fillable(['agent_id', 'department_id'])]
class AgentDepartment extends Pivot
{
    public $timestamps = false;

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
