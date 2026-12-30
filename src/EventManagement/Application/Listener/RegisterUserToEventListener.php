<?php

namespace App\EventManagement\Application\Listener;

use App\EventManagement\Application\Message\RegisterUserToEventCommand;
use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Repository\EventRepositoryInterface;
use App\EventManagement\Infrastructure\Repository\EventRepository;

class RegisterUserToEventListener
{
    private EventRepositoryInterface $repository;

    public function __construct(EventRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(RegisterUserToEventCommand $command): void
    {
        $eventUuid = $command->getEventUuid();
        $userUuid = $command->getUserUuid();

        /** @var Event $event */
        $event = $this->repository->find($eventUuid);

        if (null === $event) {
            throw new \DomainException('Event not found.');
        }

        try {
            $event->registerUser($userUuid);
            $this->repository->save($event);
        } catch (\DomainException $exception) {
            // Obsługa błędu logiki domenowej np. logowanie duplikatu
            throw new \DomainException($exception->getMessage());
        }
    }
}
