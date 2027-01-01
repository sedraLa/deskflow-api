<?php

namespace Modules\SLA\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Companies\Models\Company;
use Modules\Tickets\Enums\TicketPriority;

#[Fillable(['company_id', 'priority', 'first_response_time', 'resolution_time'])]
class SlaPolicy extends Model
{
    protected function casts(): array
    {
        return [
            'priority' => TicketPriority::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function ticketSlas(): HasMany
    {
        return $this->hasMany(TicketSla::class, 'sla_policy_id');
    }
}
