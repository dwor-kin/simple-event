<?php

namespace App\EventManagement\Domain\Entity;

use App\EventManagement\Domain\Dictionary\EventRegistryStatus;

class EventRegistry
{
    private ?int $id = null;
    private string $userUuid;
    private Event $event;
    private \DateTimeImmutable $createdAt;
    private int $status;

    public function __construct(Event $event, string $userUuid, \DateTimeImmutable $createdAt)
    {
        $this->userUuid = $userUuid;
        $this->event = $event;
        $this->createdAt = $createdAt;
        $this->status = EventRegistryStatus::REGISTERED;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserUuid(): string
    {
        return $this->userUuid;
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
