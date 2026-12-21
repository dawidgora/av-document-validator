<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use DocumentValidation\ValidationRule;

final readonly class MaxDocumentSize implements ValidationRule
{
    public function __construct(private int $maxBytes)
    {
        if ($maxBytes < 0) {
            throw new \InvalidArgumentException('Maximum document size cannot be negative.');
        }
    }

    #[\Override]
    public function validate(Document $document): array
    {
        if (strlen($document->content) <= $this->maxBytes) {
            return [];
        }

        return ["Document exceeds the maximum size of {$this->maxBytes} bytes."];
    }
}
