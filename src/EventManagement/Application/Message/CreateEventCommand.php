<?php

namespace App\EventManagement\Application\Message;

readonly final class CreateEventCommand
{
    private string $start;
    private string $end;
    public function __construct(
        private string $creator,
        private string $name,
        private string $description,
        \DateTime $start,
        \DateTime $end,
        private int $availablePlaces,
        private bool $limited
    ) {
        $this->start = $start->format(\DateTime::ATOM); // ISO8601 format
        $this->end = $end->format(\DateTime::ATOM); // ISO8601 format
    }

    public function getCreator(): string
    {
        return $this->creator;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getStart(): string
    {
        return $this->start;
    }

    public function getEnd(): string
    {
        return $this->end;
    }

    public function getAvailablePlaces(): int
    {
        return $this->availablePlaces;
    }

    public function isLimited(): bool
    {
        return $this->limited;
    }
}
