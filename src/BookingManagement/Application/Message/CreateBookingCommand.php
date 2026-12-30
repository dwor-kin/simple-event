<?php

declare(strict_types=1);

namespace App\BookingManagement\Application\Message;

final readonly class CreateBookingCommand
{
    public function __construct(
        public string $bookingId,
        public string $userId,
        public string $eventId,
    ) {
    }
}
