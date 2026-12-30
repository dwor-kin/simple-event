<?php

namespace App\EventManagement\Application\Factory;

use App\EventManagement\Application\DTO\CreateEventDTO;
use App\EventManagement\Domain\Entity\Event;
use Ramsey\Uuid\Uuid;

class CreateEventFactory
{
    public function createFromEventDTO(CreateEventDTO $dto): Event
    {
        $event = new Event(
            Uuid::uuid4()->toString()
        );

        $event->setCreator($dto->getCreator()->getValue());
        $event->setName($dto->getName()->getValue());
        $event->setDescription($dto->getDescription()->getValue());
        $event->setStart($dto->getStart()->getValue());
        $event->setEnd($dto->getEnd()->getValue());
        $event->setAvailablePlaces($dto->getAvailablePlaces()->getValue());
        $event->setLimited($dto->getIsLimited()->getValue());
        $event->setCreatedAt(new \DateTimeImmutable());
        $event->setHash($dto->getHash()->getValue());

        return $event;
    }
}
