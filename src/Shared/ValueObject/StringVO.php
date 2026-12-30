<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

use InvalidArgumentException;

class StringVO
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty($value)) {
            throw new InvalidArgumentException("Value cannot be empty.");
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
