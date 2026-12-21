<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\NonBlankContent;
use PHPUnit\Framework\TestCase;

final class NonBlankContentTest extends TestCase
{
    public function testItRejectsEmptyContentAndAsciiWhitespace(): void
    {
        $rule = new NonBlankContent();

        self::assertCount(1, $rule->validate(new Document('one', 'tenant-a', '', [])));
        self::assertCount(1, $rule->validate(new Document('two', 'tenant-a', " \t\n\r\v\f", [])));
    }

    public function testItAcceptsTextSurroundedByWhitespace(): void
    {
        $rule = new NonBlankContent();

        self::assertSame([], $rule->validate(new Document('one', 'tenant-a', " Report\n", [])));
    }
}
