<?php

namespace Modules\Users\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Modules\Departments\Models\AgentDepartment;
use Modules\Departments\Models\Department;
use Modules\Tickets\Models\Tag;
use Modules\Tickets\Models\Taggable;
use Modules\Tickets\Models\Ticket;
use Modules\Users\Enums\AvailabilityStatus;

#[Fillable(['user_id', 'availability_status'])]
class Agent extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'availability_status' => AvailabilityStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class)->using(AgentDepartment::class);
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable')->using(Taggable::class);
    }
}
