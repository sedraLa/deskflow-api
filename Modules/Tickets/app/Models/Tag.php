<?php

namespace Modules\Tickets\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Modules\Companies\Models\Company;
use Modules\Users\Models\Agent;

#[Fillable(['company_id', 'name'])]
class Tag extends Model
{
    public const UPDATED_AT = null;

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function tickets(): MorphToMany
    {
        return $this->morphedByMany(Ticket::class, 'taggable')->using(Taggable::class);
    }

    public function agents(): MorphToMany
    {
        return $this->morphedByMany(Agent::class, 'taggable')->using(Taggable::class);
    }

    public function taggables(): HasMany
    {
        return $this->hasMany(Taggable::class);
    }
}
