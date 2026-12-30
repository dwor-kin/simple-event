<?php

namespace App\EventManagement\Domain\Entity;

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

    /** @var null|Collection<int, EventRegistry> */
    private ?Collection $registrations;

    public function __construct(string $uuid)
    {
        $this->uuid = $uuid;
        $this->registrations = new ArrayCollection();
    }

    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    public function getUuid(): int
    {
        return $this->uuid;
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

    public function registerUser(string $userUuid): void
    {
        if ($this->isUserRegistered($userUuid)) {
            throw new \DomainException('User already registered for this event.');
        }

        $this->registrations[] = new EventRegistry($this, $userUuid, new \DateTimeImmutable());

        if ($this->limited === 1) {
            $this->availablePlaces--;
        }
    }

    public function unregisterUser(string $userUuid): void
    {
        $registrationToRemove = $this->registrations->filter(function (EventRegistry $registration) use ($userUuid) {
            return $registration->getUserUuid() === $userUuid;
        })->first();

        if ($registrationToRemove === false) {
            throw new \DomainException('User is not registered for this event.');
        }

        $this->registrations->removeElement($registrationToRemove);

        if ($this->limited === 1) {
            $this->availablePlaces++;
        }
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
