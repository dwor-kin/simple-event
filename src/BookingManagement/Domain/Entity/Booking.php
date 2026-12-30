<?php

namespace App\BookingManagement\Domain\Entity;

class Booking
{
    private int $id;

    private string $user;

    private string $event;

    private \DateTimeImmutable $createdAt;

    public function __construct(string $user, string $event)
    {
        $this->user = $user;
        $this->event = $event;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function getEvent(): string
    {
        return $this->event;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
