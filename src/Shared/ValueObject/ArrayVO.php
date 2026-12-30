<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

use InvalidArgumentException;

final class ArrayVO
{
    private array $values;

    public function __construct(array $values)
    {
        if (empty($values)) {
            throw new InvalidArgumentException("Array cannot be empty.");
        }
        $this->values = $values;
    }

    public function getValues(): array
    {
        return $this->values;
    }
}
