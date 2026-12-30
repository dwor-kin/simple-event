<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

use InvalidArgumentException;
use Ramsey\Uuid\Uuid;

class UuidVO extends StringVO
{
    public function __construct(string $uuid)
    {
        if (!Uuid::isValid($uuid)) {
            throw new InvalidArgumentException("Invalid UUID: {$uuid}");
        }
        parent::__construct($uuid);
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid4()->toString());
    }
}
