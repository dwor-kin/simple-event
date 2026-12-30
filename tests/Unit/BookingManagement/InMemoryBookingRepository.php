<?php

declare(strict_types=1);

namespace App\Tests\Unit\BookingManagement;

use App\BookingManagement\Domain\Entity\Booking;
use App\BookingManagement\Domain\Repository\BookingRepositoryInterface;

final class InMemoryBookingRepository implements BookingRepositoryInterface
{
    /** @var array<string, Booking> */
    public array $bookings = [];

    public function save(Booking $booking): void
    {
        $this->bookings[$booking->getId()] = $booking;
    }

    public function findById(string $id): ?Booking
    {
        return $this->bookings[$id] ?? null;
    }

    public function findByUserAndEvent(string $userId, string $eventId): ?Booking
    {
        foreach ($this->bookings as $booking) {
            if ($booking->getUserId() === $userId && $booking->getEventId() === $eventId) {
                return $booking;
            }
        }

        return null;
    }
}
