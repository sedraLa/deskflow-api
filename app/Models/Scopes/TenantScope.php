<?php

namespace App\Models\Scopes;

use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use RuntimeException;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        /** @var TenantContext $context */
        $context = app(TenantContext::class);

        if (! $context->hasCompany()) {
            throw new RuntimeException(
                'Tenant scope applied without an active company context. '
                . 'Ensure TenantMiddleware runs before accessing tenant-scoped models.'
            );
        }

        $builder->where($model->getTable() . '.company_id', $context->getCompanyId());
    }
}
