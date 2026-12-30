<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

class IntegerVO
{
    private int $value;

    public function __construct(int $value)
    {
        $this->value = $value;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function equals(IntegerVO $other): bool
    {
        return $this->value === $other->value;
    }
}
