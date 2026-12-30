<?php

declare(strict_types=1);

namespace App\Shared\ValueObject;

use InvalidArgumentException;

class Hash256VO
{
    private string $hash;

    public function __construct(string $value)
    {
        $this->hash = hash('sha256', $value);
    }

    public function getValue(): string
    {
        return $this->hash;
    }

    public function equals(Hash256VO $other): bool
    {
        return $this->hash === $other->hash;
    }

    public static function fromHash(string $hash): self
    {
        if (strlen($hash) !== 64 || !ctype_xdigit($hash)) {
            throw new InvalidArgumentException("Invalid SHA256 hash: {$hash}");
        }
        $instance = new self('');
        $instance->hash = $hash;
        return $instance;
    }
}
