<?php

declare(strict_types=1);

namespace DocumentValidation;

final readonly class InMemoryTenantRuleProvider implements TenantRuleProvider
{
    /**
     * @param array<array-key, list<ValidationRule>> $rulesByTenant
     */
    public function __construct(private array $rulesByTenant)
    {
        foreach ($rulesByTenant as $tenantId => $rules) {
            if ($rules === []) {
                throw new \InvalidArgumentException("Tenant {$tenantId} must have at least one validation rule.");
            }
        }
    }

    #[\Override]
    public function rulesFor(string $tenantId): array
    {
        if (!array_key_exists($tenantId, $this->rulesByTenant)) {
            throw new UnknownTenant("Unknown tenant: {$tenantId}");
        }

        return $this->rulesByTenant[$tenantId];
    }
}
