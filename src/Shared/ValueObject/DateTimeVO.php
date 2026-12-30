<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

class DateTimeVO
{
    private \DateTimeImmutable $value;

    public function __construct(string $dateTime)
    {
        $this->value = new \DateTimeImmutable($dateTime);
    }

    public function getValue(): \DateTimeImmutable
    {
        return $this->value;
    }

    public function equals(DateTimeVO $other): bool
    {
        return $this->value == $other->value;
    }
}
