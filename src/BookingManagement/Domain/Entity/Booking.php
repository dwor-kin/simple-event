<?php

declare(strict_types=1);

namespace App\BookingManagement\Domain\Entity;

use App\BookingManagement\Domain\Exception\InvalidBookingTransition;

/**
 * Reservation of one user for one event, and its current state.
 *
 * Moving to the status the booking already has does nothing, so that
 * a message delivered twice is harmless.
 */
class Booking
{
    private const UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';

    private string $id;

    private string $userId;

    private string $eventId;

    private BookingStatus $status;

    private \DateTimeImmutable $createdAt;

    public function __construct(string $id, string $userId, string $eventId, \DateTimeImmutable $createdAt)
    {
        $this->id = self::uuid($id, 'booking id');
        $this->userId = self::uuid($userId, 'user id');
        $this->eventId = self::uuid($eventId, 'event id');
        $this->status = BookingStatus::Pending;
        $this->createdAt = $createdAt;
    }

    public function confirm(): void
    {
        $this->changeStatus(BookingStatus::Confirmed, BookingStatus::Pending, BookingStatus::Waitlisted);
    }

    public function waitlist(): void
    {
        $this->changeStatus(BookingStatus::Waitlisted, BookingStatus::Pending);
    }

    public function reject(): void
    {
        $this->changeStatus(BookingStatus::Rejected, BookingStatus::Pending);
    }

    public function cancel(): void
    {
        $this->changeStatus(
            BookingStatus::Cancelled,
            BookingStatus::Pending,
            BookingStatus::Confirmed,
            BookingStatus::Waitlisted,
        );
    }

    /**
     * Books again after a rejection or cancellation: a user has one booking per event.
     */
    public function reopen(): void
    {
        $this->changeStatus(BookingStatus::Pending, BookingStatus::Rejected, BookingStatus::Cancelled);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function getEventId(): string
    {
        return $this->eventId;
    }

    public function getStatus(): BookingStatus
    {
        return $this->status;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function changeStatus(BookingStatus $target, BookingStatus ...$allowedFrom): void
    {
        if ($this->status === $target) {
            return;
        }

        if (!in_array($this->status, $allowedFrom, true)) {
            throw InvalidBookingTransition::between($this->status, $target);
        }

        $this->status = $target;
    }

    private static function uuid(string $value, string $name): string
    {
        if (preg_match(self::UUID_PATTERN, $value) !== 1) {
            throw new \InvalidArgumentException(sprintf('Invalid %s: "%s".', $name, $value));
        }

        return strtolower($value);
    }
}
