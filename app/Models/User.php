<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Companies\Models\Company;
use Modules\Integrations\Models\ApiKey;
use Modules\Integrations\Models\Webhook;
use Modules\Notifications\Models\Notification;
use Modules\Reports\Models\ActivityLog;
use Modules\Tickets\Models\Attachment;
use Modules\Tickets\Models\CannedResponse;
use Modules\Tickets\Models\Feedback;
use Modules\Tickets\Models\Ticket;
use Modules\Tickets\Models\TicketMerge;
use Modules\Tickets\Models\TicketMessage;
use Modules\Users\Models\Agent;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function agent(): HasOne
    {
        return $this->hasOne(Agent::class);
    }

    public function customerTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'customer_id');
    }

    public function ticketMessages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function uploadedAttachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'uploaded_by');
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class, 'created_by');
    }

    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class, 'created_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class, 'customer_id');
    }

    public function cannedResponses(): HasMany
    {
        return $this->hasMany(CannedResponse::class, 'created_by');
    }

    public function ticketMerges(): HasMany
    {
        return $this->hasMany(TicketMerge::class, 'merged_by');
    }
}
