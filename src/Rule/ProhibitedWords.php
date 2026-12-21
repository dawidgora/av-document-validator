<?php

declare(strict_types=1);

namespace DocumentValidation\Rule;

use DocumentValidation\Document;
use DocumentValidation\ValidationRule;

final readonly class ProhibitedWords implements ValidationRule
{
    /** @param list<string> $words */
    public function __construct(private array $words)
    {
        if ($words === []) {
            throw new \InvalidArgumentException('At least one prohibited word is required.');
        }

        foreach ($words as $word) {
            if ($word === '' || !self::isValidUtf8($word)) {
                throw new \InvalidArgumentException('Each prohibited word must be a non-empty UTF-8 string.');
            }

            if ($word !== trim($word, " \t\n\r\v\f")) {
                throw new \InvalidArgumentException('Prohibited words must not start or end with whitespace.');
            }
        }
    }

    #[\Override]
    public function validate(Document $document): array
    {
        if (!self::isValidUtf8($document->content)) {
            return ['Document content is not valid UTF-8.'];
        }

        $errors = [];
        foreach ($this->words as $word) {
            $pattern = '/(?<![\p{L}\p{N}\p{M}_])' . preg_quote($word, '/') . '(?![\p{L}\p{N}\p{M}_])/iu';
            $matched = preg_match($pattern, $document->content);
            if ($matched === false) {
                throw new \RuntimeException('Unable to evaluate prohibited-word rule.');
            }
            if ($matched === 1) {
                $errors[] = "Document contains prohibited word: {$word}.";
            }
        }

        return $errors;
    }

    private static function isValidUtf8(string $text): bool
    {
        return preg_match('//u', $text) === 1;
    }
}
