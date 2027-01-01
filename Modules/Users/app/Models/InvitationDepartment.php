<?php

namespace Modules\Users\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Modules\Departments\Models\Department;

#[Table('invitation_departments')]
#[Fillable(['invitation_id', 'department_id'])]
class InvitationDepartment extends Pivot
{
    public $timestamps = false;

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(EmployeeInvitation::class, 'invitation_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
