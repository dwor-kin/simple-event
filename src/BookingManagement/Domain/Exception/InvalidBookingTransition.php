<?php

declare(strict_types=1);

namespace App\BookingManagement\Domain\Exception;

use App\BookingManagement\Domain\Entity\BookingStatus;

final class InvalidBookingTransition extends \DomainException
{
    public static function between(BookingStatus $from, BookingStatus $to): self
    {
        return new self(sprintf('Booking cannot change status from "%s" to "%s".', $from->value, $to->value));
    }
}
