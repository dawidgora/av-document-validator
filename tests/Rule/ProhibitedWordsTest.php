<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\ProhibitedWords;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProhibitedWordsTest extends TestCase
{
    public function testItMatchesWholeWordsIgnoringCaseInUtf8(): void
    {
        $rule = new ProhibitedWords(['draft', 'żółć']);
        $document = new Document('one', 'tenant-b', 'DRAFT! (ŻÓŁĆ) DRAFT.', []);

        $errors = $rule->validate($document);

        self::assertCount(2, $errors);
        self::assertStringContainsString('draft', $errors[0]);
        self::assertStringContainsString('żółć', $errors[1]);
    }

    public function testItDoesNotMatchPartsOfWords(): void
    {
        $rule = new ProhibitedWords(['draft']);
        $document = new Document('one', 'tenant-b', 'redraft drafty draft2 ędraft', []);

        self::assertSame([], $rule->validate($document));
    }

    public function testInvalidUtf8IsNotSilentlyAccepted(): void
    {
        $rule = new ProhibitedWords(['draft']);

        self::assertCount(1, $rule->validate(new Document('one', 'tenant-b', "\xFF", [])));
    }

    #[DataProvider('invalidConfigurations')]
    public function testItRejectsInvalidConfiguration(array $words): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new ProhibitedWords($words);
    }

    public static function invalidConfigurations(): array
    {
        return [
            'no words' => [[]],
            'empty word' => [['']],
            'invalid UTF-8' => [["\xFF"]],
            'leading whitespace' => [["\tdraft"]],
            'trailing space' => [['draft ']],
        ];
    }
}
