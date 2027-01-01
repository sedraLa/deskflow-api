<?php

namespace Modules\Companies\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Companies\Enums\CompanyStatus;
use Modules\Departments\Models\Department;
use Modules\Integrations\Models\ApiKey;
use Modules\Integrations\Models\Webhook;
use Modules\Reports\Models\ActivityLog;
use Modules\SLA\Models\SlaPolicy;
use Modules\Tickets\Models\Attachment;
use Modules\Tickets\Models\CannedResponse;
use Modules\Tickets\Models\Tag;
use Modules\Tickets\Models\Ticket;
use Modules\Users\Models\EmployeeInvitation;

#[Fillable(['name', 'email', 'timezone', 'status', 'subscription_plan_id'])]
class Company extends Model
{
    use HasFactory;

    protected static function newFactory(): \Modules\Companies\Database\Factories\CompanyFactory
    {
        return \Modules\Companies\Database\Factories\CompanyFactory::new();
    }
    protected function casts(): array
    {
        return [
            'status' => CompanyStatus::class,
        ];
    }

    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function workingHours(): HasMany
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(EmployeeInvitation::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class);
    }

    public function slaPolicies(): HasMany
    {
        return $this->hasMany(SlaPolicy::class);
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class);
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function cannedResponses(): HasMany
    {
        return $this->hasMany(CannedResponse::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}
