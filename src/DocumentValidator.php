<?php

declare(strict_types=1);

namespace DocumentValidation;

final readonly class DocumentValidator
{
    public function __construct(private TenantRuleProvider $ruleProvider)
    {
    }

    public function validate(Document $document): ValidationResult
    {
        $errors = [];

        foreach ($this->ruleProvider->rulesFor($document->tenantId) as $rule) {
            array_push($errors, ...$rule->validate($document));
        }

        return new ValidationResult($errors);
    }
}
