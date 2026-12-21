<?php

declare(strict_types=1);

namespace DocumentValidation;

final readonly class ValidationResult
{
    public bool $isValid;

    /** @param list<string> $errors */
    public function __construct(public array $errors)
    {
        $this->isValid = $errors === [];
    }
}
