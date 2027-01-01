<?php

namespace Modules\SLA\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Tickets\Models\Ticket;

#[Fillable(['ticket_id', 'sla_policy_id', 'first_response_due_at', 'resolution_due_at', 'first_responded_at', 'resolved_at', 'is_first_response_breached', 'is_resolution_breached', 'paused_at'])]
class TicketSla extends Model
{
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'first_response_due_at' => 'datetime',
            'resolution_due_at' => 'datetime',
            'first_responded_at' => 'datetime',
            'resolved_at' => 'datetime',
            'paused_at' => 'datetime',
            'is_first_response_breached' => 'boolean',
            'is_resolution_breached' => 'boolean',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(SlaPolicy::class, 'sla_policy_id');
    }
}
