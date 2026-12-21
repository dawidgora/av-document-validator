<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Rule;

use DocumentValidation\Document;
use DocumentValidation\Rule\MaxDocumentSize;
use PHPUnit\Framework\TestCase;

final class MaxDocumentSizeTest extends TestCase
{
    public function testItCountsBytesAndAcceptsTheExactLimit(): void
    {
        $rule = new MaxDocumentSize(2);

        self::assertSame([], $rule->validate(new Document('one', 'tenant-a', 'ę', [])));
        self::assertCount(1, $rule->validate(new Document('two', 'tenant-a', 'ęa', [])));
    }

    public function testZeroIsAValidLimitForEmptyContent(): void
    {
        $rule = new MaxDocumentSize(0);

        self::assertSame([], $rule->validate(new Document('one', 'tenant-a', '', [])));
        self::assertCount(1, $rule->validate(new Document('two', 'tenant-a', 'a', [])));
    }

    public function testANegativeLimitIsAConfigurationError(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new MaxDocumentSize(-1);
    }
}
