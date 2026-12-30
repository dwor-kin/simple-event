<?php

declare(strict_types=1);

namespace App\Tests\Unit\Shared;

use App\Shared\ValueObject\Hash256VO;
use App\Shared\ValueObject\UuidVO;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ValueObjectTest extends TestCase
{
    public function testUuidRejectsInvalidValue(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new UuidVO('not-a-uuid');
    }

    public function testHashRejectsInvalidHash(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Hash256VO::fromHash('abc');
    }
}
