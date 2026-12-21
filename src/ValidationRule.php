<?php

declare(strict_types=1);

namespace DocumentValidation;

interface ValidationRule
{
    /** @return list<string> Error messages from this rule, or an empty list if the document passes it. */
    public function validate(Document $document): array;
}
