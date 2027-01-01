<?php

namespace Modules\Users\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Companies\Models\Company;
use Modules\Departments\Models\Department;
use Modules\Users\Enums\InvitationStatus;

#[Fillable(['company_id', 'email', 'token_hash', 'role', 'status', 'expires_at', 'accepted_at'])]
#[Hidden(['token_hash'])]
class EmployeeInvitation extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'status' => InvitationStatus::class,
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'invitation_departments', 'invitation_id', 'department_id')->using(InvitationDepartment::class);
    }
}
