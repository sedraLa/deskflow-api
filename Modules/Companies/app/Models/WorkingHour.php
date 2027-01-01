<?php

namespace Modules\Companies\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['company_id', 'day_of_week', 'start_time', 'end_time', 'is_working_day'])]
class WorkingHour extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_working_day' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
