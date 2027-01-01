<?php

namespace Modules\Tickets\Models;

use App\Models\Scopes\TenantScope;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Modules\Companies\Models\Company;
use Modules\Departments\Models\Department;
use Modules\Notifications\Models\Notification;
use Modules\Reports\Models\ActivityLog;
use Modules\SLA\Models\TicketSla;
use Modules\Tickets\Enums\TicketPriority;
use Modules\Tickets\Enums\TicketStatus;
use Modules\Users\Models\Agent;
use App\Models\User;

// company_id is intentionally excluded from fillable — it is always assigned from TenantContext.
#[Fillable(['customer_id', 'department_id', 'assigned_to', 'parent_ticket_id', 'ticket_number', 'subject', 'description', 'status', 'priority', 'resolved_at', 'closed_at', 'waiting_for_customer_since', 'customer_reminder_sent_at'])]
class Ticket extends Model
{
    use HasFactory;

    protected static function newFactory(): \Modules\Tickets\Database\Factories\TicketFactory
    {
        return \Modules\Tickets\Database\Factories\TicketFactory::new();
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function (Ticket $ticket): void {
            /** @var TenantContext $context */
            $context = app(TenantContext::class);
            $ticket->company_id = $context->getCompanyId();
        });
    }
    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'waiting_for_customer_since' => 'datetime',
            'customer_reminder_sent_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'assigned_to');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'parent_ticket_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Ticket::class, 'parent_ticket_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable')->using(Taggable::class);
    }

    public function sla(): HasOne
    {
        return $this->hasOne(TicketSla::class);
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function mergesAsSource(): HasMany
    {
        return $this->hasMany(TicketMerge::class, 'source_ticket_id');
    }

    public function mergesAsTarget(): HasMany
    {
        return $this->hasMany(TicketMerge::class, 'target_ticket_id');
    }
}
