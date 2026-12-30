<?php

namespace App\EventManagement\Application\Listener;

use App\EventManagement\Application\DTO\CreateEventDTO;
use App\EventManagement\Application\Factory\CreateEventFactory;
use App\EventManagement\Application\Message\CreateEventCommand;
use App\EventManagement\Domain\Repository\EventRepositoryInterface;
use App\Shared\ValueObject\DateTimeVO;
use App\Shared\ValueObject\Hash256VO;
use App\Shared\ValueObject\IntegerVO;
use App\Shared\ValueObject\StringVO;
use App\Shared\ValueObject\UuidVO;

class CreateEventListener
{
    private CreateEventFactory $factory;
    private EventRepositoryInterface $repository;

    public function __construct(CreateEventFactory $factory, EventRepositoryInterface $repository)
    {
        $this->factory = $factory;
        $this->repository = $repository;
    }

    public function __invoke(CreateEventCommand $command): void
    {
        $hash = new Hash256VO($command->getCreator() . $command->getName() . $command->getDescription());

        // implement middleware to remove duplicated message from queue
        if ($this->repository->findEventByHash($hash->getValue()) !== null) {
            throw new \DomainException('Event already exists');
        };

        $dto = new CreateEventDTO(
            new UuidVO($command->getCreator()),
            new StringVO($command->getName()),
            new StringVO($command->getDescription()),
            new DateTimeVO($command->getStart()),
            new DateTimeVO($command->getEnd()),
            new IntegerVO($command->getAvailablePlaces()),
            new IntegerVO($command->isLimited()),
            $hash,
        );

        $event = $this->factory->createFromEventDTO(
          $dto
        );

        $this->repository->save($event);
    }
}
