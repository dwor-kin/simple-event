<?php

declare(strict_types=1);

namespace App\EventManagement\Domain\Entity;

use App\EventManagement\Domain\Dictionary\EventRegistryStatus;
use App\EventManagement\Domain\Dictionary\ParticipantRole;

class EventRegistry
{
    /** @phpstan-ignore property.unusedType (assigned by Doctrine) */
    private ?int $id = null;
    private string $userUuid;
    private Event $event;
    private \DateTimeImmutable $createdAt;
    private int $status;
    private ParticipantRole $role;

    public function __construct(Event $event, string $userUuid, \DateTimeImmutable $createdAt, ParticipantRole $role = ParticipantRole::Participant)
    {
        $this->userUuid = $userUuid;
        $this->event = $event;
        $this->createdAt = $createdAt;
        $this->status = EventRegistryStatus::REGISTERED;
        $this->role = $role;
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

    public function getRole(): ParticipantRole
    {
        return $this->role;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): void
    {
        $this->status = $status;
    }
}
