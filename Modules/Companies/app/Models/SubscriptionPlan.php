<?php

namespace Modules\Companies\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'employee_limit', 'monthly_ticket_limit', 'attachment_limit_mb', 'public_api_access', 'api_rate_limit'])]
class SubscriptionPlan extends Model
{
    protected function casts(): array
    {
        return [
            'public_api_access' => 'boolean',
        ];
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
}
