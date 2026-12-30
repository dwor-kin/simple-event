<?php

declare(strict_types=1);

namespace App\Shared\IntegrationEvent;

/** EventManagement -> BookingManagement: no seat for this booking. */
final readonly class SeatRejected
{
    public const NO_SEATS = 'no_seats';
    public const EVENT_NOT_FOUND = 'event_not_found';

    public function __construct(
        public string $messageId,
        public string $bookingId,
        public string $eventId,
        public string $reason,
        public string $occurredAt,
    ) {
    }
}
