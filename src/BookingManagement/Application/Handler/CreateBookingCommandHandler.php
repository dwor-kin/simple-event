<?php

declare(strict_types=1);

namespace App\BookingManagement\Application\Handler;

use App\BookingManagement\Application\Message\CreateBookingCommand;
use App\BookingManagement\Domain\Entity\Booking;
use App\BookingManagement\Domain\Entity\BookingStatus;
use App\BookingManagement\Domain\Repository\BookingRepositoryInterface;
use App\Shared\IntegrationEvent\BookingRequested;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
final readonly class CreateBookingCommandHandler
{
    public function __construct(
        private BookingRepositoryInterface $bookings,
        private MessageBusInterface $messageBus,
    ) {
    }

    public function __invoke(CreateBookingCommand $command): void
    {
        $booking = $this->bookings->findByUserAndEvent($command->userId, $command->eventId);

        if ($booking === null) {
            $booking = new Booking(
                $command->bookingId,
                $command->userId,
                $command->eventId,
                new \DateTimeImmutable(),
            );
            $this->bookings->save($booking);
        } elseif (in_array($booking->getStatus(), [BookingStatus::Rejected, BookingStatus::Cancelled], true)) {
            $booking->reopen();
            $this->bookings->save($booking);
        }

        // Published for every pending booking: if publishing failed before, the retry sends it,
        // and EventManagement does not reserve a second seat for a duplicate.
        if ($booking->getStatus() === BookingStatus::Pending) {
            $this->messageBus->dispatch(new BookingRequested(
                Uuid::uuid4()->toString(),
                $booking->getId(),
                $booking->getUserId(),
                $booking->getEventId(),
                (new \DateTimeImmutable())->format(\DateTimeInterface::ATOM),
            ));
        }
    }
}
