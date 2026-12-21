<?php

declare(strict_types=1);

namespace DocumentValidation;

interface TenantRuleProvider
{
    /**
     * @return non-empty-list<ValidationRule>
     * @throws UnknownTenant
     */
    public function rulesFor(string $tenantId): array;
}
