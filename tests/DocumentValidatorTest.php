<?php

declare(strict_types=1);

namespace DocumentValidation\Tests;

use DocumentValidation\Document;
use DocumentValidation\DocumentValidator;
use DocumentValidation\InMemoryTenantRuleProvider;
use DocumentValidation\Rule\MaxDocumentSize;
use DocumentValidation\Rule\ProhibitedWords;
use DocumentValidation\UnknownTenant;
use DocumentValidation\ValidationRule;
use PHPUnit\Framework\TestCase;

final class DocumentValidatorTest extends TestCase
{
    public function testTheDocumentTenantDeterminesWhichRulesRun(): void
    {
        $validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            'tenant-a' => [self::returningErrors()],
            'tenant-b' => [self::returningErrors('Author is required')],
        ]));

        $accepted = $validator->validate(new Document('one', 'tenant-a', 'Report', []));
        $rejected = $validator->validate(new Document('two', 'tenant-b', 'Report', []));

        self::assertTrue($accepted->isValid);
        self::assertSame([], $accepted->errors);
        self::assertFalse($rejected->isValid);
        self::assertSame(['Author is required'], $rejected->errors);
    }

    public function testItCollectsAllErrorsInRuleOrder(): void
    {
        $validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            'tenant-a' => [
                self::returningErrors('First error', 'Second error'),
                self::returningErrors(),
                self::returningErrors('Third error'),
            ],
        ]));

        $result = $validator->validate(new Document('one', 'tenant-a', '', []));

        self::assertFalse($result->isValid);
        self::assertSame(['First error', 'Second error', 'Third error'], $result->errors);
    }

    public function testInvalidUtf8OnlyFailsWhenTheTenantUsesTheProhibitedWordsRule(): void
    {
        $sizeLimit = new MaxDocumentSize(1024);
        $validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            'tenant-a' => [$sizeLimit],
            'tenant-b' => [$sizeLimit, new ProhibitedWords(['draft'])],
        ]));

        $accepted = $validator->validate(new Document('one', 'tenant-a', "\xFF", []));
        $rejected = $validator->validate(new Document('two', 'tenant-b', "\xFF", []));

        self::assertTrue($accepted->isValid);
        self::assertFalse($rejected->isValid);
        self::assertSame(['Document content is not valid UTF-8.'], $rejected->errors);
    }

    public function testATenantCannotBeConfiguredWithoutRules(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new InMemoryTenantRuleProvider(['tenant-a' => []]);
    }

    public function testNumericTenantIdsCanBeUsedAsConfigurationKeys(): void
    {
        $validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            '42' => [self::returningErrors('Not allowed')],
        ]));

        $result = $validator->validate(new Document('one', '42', '', []));

        self::assertSame(['Not allowed'], $result->errors);
    }

    public function testAnUnknownTenantDoesNotFallBackToAnEmptyRuleSet(): void
    {
        $validator = new DocumentValidator(new InMemoryTenantRuleProvider([
            'tenant-a' => [self::returningErrors()],
        ]));

        $this->expectException(UnknownTenant::class);

        $validator->validate(new Document('one', 'unknown', '', []));
    }

    private static function returningErrors(string ...$errors): ValidationRule
    {
        $rule = self::createStub(ValidationRule::class);
        $rule->method('validate')->willReturn($errors);

        return $rule;
    }
}
