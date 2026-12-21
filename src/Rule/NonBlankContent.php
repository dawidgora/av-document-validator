<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use DocumentValidation\ValidationRule;

final readonly class NonBlankContent implements ValidationRule
{
    #[\Override]
    public function validate(Document $document): array
    {
        return trim($document->content, " \t\n\r\v\f") === ''
            ? ['Document content must not be blank.']
            : [];
    }
}
