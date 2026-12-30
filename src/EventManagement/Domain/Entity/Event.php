<?php

declare(strict_types=1);

namespace App\EventManagement\Domain\Entity;

use App\EventManagement\Domain\Dictionary\ParticipantRole;
use App\EventManagement\Domain\Exception\NoSeatsAvailable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Event
{
    private string $uuid;

    private string $creator;

    private string $name;

    private string $description;

    private \DateTimeImmutable $start;

    private \DateTimeImmutable $end;

    private int $availablePlaces;

    private int $limited;

    private \DateTimeImmutable $createdAt;

    private string $hash;

    /** @var Collection<int, EventRegistry> */
    private Collection $registrations;

    /** Optimistic lock: two workers cannot take the same last seat. */
    private int $version = 1;

    public function __construct(string $uuid)
    {
        $this->uuid = $uuid;
        $this->registrations = new ArrayCollection();
    }

    /**
     * @return Collection<int, EventRegistry>
     */
    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }

    public function setCreator(string $creator): void
    {
        $this->creator = $creator;
    }

    public function getStart(): \DateTimeImmutable
    {
        return $this->start;
    }

    public function setStart(\DateTimeImmutable $start): void
    {
        $this->start = $start;
    }

    public function getEnd(): \DateTimeImmutable
    {
        return $this->end;
    }

    public function setEnd(\DateTimeImmutable $end): void
    {
        $this->end = $end;
    }

    public function getAvailablePlaces(): int
    {
        return $this->availablePlaces;
    }

    public function setAvailablePlaces(int $availablePlaces): void
    {
        $this->availablePlaces = $availablePlaces;
    }

    public function getLimited(): int
    {
        return $this->limited;
    }

    public function setLimited(int $limited): void
    {
        $this->limited = $limited;
    }

    public function setHash(string $hash): static
    {
        $this->hash = $hash;

        return $this;
    }

    public function getHash(): string
    {
        return $this->hash;
    }

    public function registerUser(string $userUuid, ParticipantRole $role = ParticipantRole::Participant): void
    {
        if ($this->isUserRegistered($userUuid)) {
            throw new \DomainException('User already registered for this event.');
        }

        // A host does not take a seat.
        $takesSeat = $this->limited === 1 && $role === ParticipantRole::Participant;

        if ($takesSeat && $this->availablePlaces <= 0) {
            throw new NoSeatsAvailable('No seats left for this event.');
        }

        $this->registrations->add(new EventRegistry($this, $userUuid, new \DateTimeImmutable(), $role));

        if ($takesSeat) {
            $this->availablePlaces--;
        }
    }

    public function unregisterUser(string $userUuid): void
    {
        foreach ($this->registrations as $registration) {
            if ($registration->getUserUuid() !== $userUuid) {
                continue;
            }

            $this->registrations->removeElement($registration);

            if ($this->limited === 1 && $registration->getRole() === ParticipantRole::Participant) {
                $this->availablePlaces++;
            }

            return;
        }

        throw new \DomainException('User is not registered for this event.');
    }

    public function isUserRegistered(string $userUuid): bool
    {
        foreach ($this->registrations as $registration) {
            if ($registration->getUserUuid() === $userUuid) {
                return true;
            }
        }

        return false;
    }
}
