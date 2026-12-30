<?php

declare(strict_types=1);

namespace App\EventManagement\Application\DTO;

use App\Shared\ValueObject\DateTimeVO;
use App\Shared\ValueObject\Hash256VO;
use App\Shared\ValueObject\IntegerVO;
use App\Shared\ValueObject\StringVO;
use App\Shared\ValueObject\UuidVO;

readonly class CreateEventDTO
{
    public function __construct(
        private UuidVO $creator,
        private StringVO $name,
        private StringVO $description,
        private DateTimeVO $start,
        private DateTimeVO $end,
        private IntegerVO $availablePlaces,
        private IntegerVO $isLimited,
        private Hash256VO $hash
    ) {
    }

    public function getCreator(): UuidVO
    {
        return $this->creator;
    }

    public function getName(): StringVO
    {
        return $this->name;
    }

    public function getDescription(): StringVO
    {
        return $this->description;
    }

    public function getStart(): DateTimeVO
    {
        return $this->start;
    }

    public function getEnd(): DateTimeVO
    {
        return $this->end;
    }

    public function getAvailablePlaces(): IntegerVO
    {
        return $this->availablePlaces;
    }

    public function getIsLimited(): IntegerVO
    {
        return $this->isLimited;
    }

    public function getHash(): Hash256VO
    {
        return $this->hash;
    }
}