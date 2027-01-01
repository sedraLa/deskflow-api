<?php

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

class TenantContext
{
    private ?int $companyId = null;

    public function setCompanyId(int $companyId): void
    {
        if ($companyId <= 0) {
            throw new InvalidArgumentException('Company ID must be a positive integer.');
        }

        $this->companyId = $companyId;
    }

    public function getCompanyId(): int
    {
        if ($this->companyId === null) {
            throw new RuntimeException('No tenant company context has been set.');
        }

        return $this->companyId;
    }

    public function hasCompany(): bool
    {
        return $this->companyId !== null;
    }

    public function clear(): void
    {
        $this->companyId = null;
    }
}
