<?php

declare(strict_types=1);

namespace App\Shared\IntegrationEvent;

/** BookingManagement -> EventManagement: reserve a seat. */
final readonly class BookingRequested
{
    public function __construct(
        public string $messageId,
        public string $bookingId,
        public string $userId,
        public string $eventId,
        public string $occurredAt,
    ) {
    }
}
