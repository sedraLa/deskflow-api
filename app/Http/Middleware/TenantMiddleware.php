<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function __construct(private readonly TenantContext $tenantContext)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $companyId = $user->company_id;

        if ($companyId === null) {
            return response()->json(['message' => 'No company association found for this user.'], 403);
        }

        $this->tenantContext->setCompanyId($companyId);

        try {
            return $next($request);
        } finally {
            $this->tenantContext->clear();
        }
    }
}
