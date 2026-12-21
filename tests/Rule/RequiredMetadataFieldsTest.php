<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\RequiredMetadataFields;
use PHPUnit\Framework\TestCase;

final class RequiredMetadataFieldsTest extends TestCase
{
    public function testItRejectsAnEmptyFieldList(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new RequiredMetadataFields([]);
    }

    public function testPresentKeysCountEvenWhenValuesAreFalsy(): void
    {
        $rule = new RequiredMetadataFields(['author', 'published', 'revision']);
        $document = new Document('one', 'tenant-a', '', [
            'author' => null,
            'published' => false,
            'revision' => 0,
        ]);

        self::assertSame([], $rule->validate($document));
    }

    public function testItReportsEachMissingKey(): void
    {
        $rule = new RequiredMetadataFields(['title', 'author', 'revision']);
        $document = new Document('one', 'tenant-a', '', ['title' => 'Quarterly report']);

        $errors = $rule->validate($document);

        self::assertCount(2, $errors);
        self::assertStringContainsString('author', $errors[0]);
        self::assertStringContainsString('revision', $errors[1]);
    }
}
