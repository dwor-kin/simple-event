<?php

declare(strict_types=1);

namespace App\Shared\IntegrationEvent;

/** EventManagement -> BookingManagement: the user is on the event's list. */
final readonly class SeatReserved
{
    public function __construct(
        public string $messageId,
        public string $bookingId,
        public string $eventId,
        public string $occurredAt,
    ) {
    }
}
