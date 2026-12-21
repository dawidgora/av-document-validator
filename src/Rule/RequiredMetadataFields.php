<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use DocumentValidation\ValidationRule;

final readonly class RequiredMetadataFields implements ValidationRule
{
    /** @param list<string> $fields */
    public function __construct(private array $fields)
    {
        if ($fields === []) {
            throw new \InvalidArgumentException('Specify at least one metadata field.');
        }
    }

    #[\Override]
    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->fields as $field) {
            if (!array_key_exists($field, $document->metadata)) {
                $errors[] = "Missing required metadata field: {$field}.";
            }
        }

        return $errors;
    }
}
