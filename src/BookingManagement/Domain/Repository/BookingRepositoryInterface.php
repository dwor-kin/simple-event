<?php

declare(strict_types=1);

namespace App\BookingManagement\Domain\Repository;

use App\BookingManagement\Domain\Entity\Booking;

interface BookingRepositoryInterface
{
    public function save(Booking $booking): void;

    public function findById(string $id): ?Booking;

    public function findByUserAndEvent(string $userId, string $eventId): ?Booking;
}
