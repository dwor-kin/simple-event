<?php

declare(strict_types=1);

namespace App\EventManagement\Application\Handler;

use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Exception\NoSeatsAvailable;
use App\EventManagement\Domain\Repository\EventRepositoryInterface;
use App\Shared\IntegrationEvent\BookingRequested;
use App\Shared\IntegrationEvent\SeatRejected;
use App\Shared\IntegrationEvent\SeatReserved;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
final readonly class BookingRequestedHandler
{
    public function __construct(
        private EventRepositoryInterface $events,
        private MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(BookingRequested $message): void
    {
        $event = $this->events->find($message->eventId);

        if (!$event instanceof Event) {
            $this->reject($message, SeatRejected::EVENT_NOT_FOUND);

            return;
        }

        // Already on the list (duplicate or lost reply): answer again without taking a seat.
        if (!$event->isUserRegistered($message->userId)) {
            try {
                $event->registerUser($message->userId);
            } catch (NoSeatsAvailable) {
                $this->reject($message, SeatRejected::NO_SEATS);

                return;
            }

            $this->events->save($event);
        }

        $this->messageBus->dispatch(new SeatReserved(
            Uuid::uuid4()->toString(),
            $message->bookingId,
            $message->eventId,
            $this->now(),
        ));
    }

    private function reject(BookingRequested $message, string $reason): void
    {
        $this->messageBus->dispatch(new SeatRejected(
            Uuid::uuid4()->toString(),
            $message->bookingId,
            $message->eventId,
            $reason,
            $this->now(),
        ));
    }

    private function now(): string
    {
        return (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM);
    }
}
