<?php

declare(strict_types=1);

namespace App\Tests\Unit\BookingManagement;

use App\BookingManagement\Domain\Entity\Booking;
use App\BookingManagement\Domain\Entity\BookingStatus;
use App\BookingManagement\Domain\Exception\InvalidBookingTransition;
use PHPUnit\Framework\TestCase;

final class BookingTest extends TestCase
{
    private const ID = '11111111-1111-4111-8111-111111111111';
    private const USER_ID = '22222222-2222-4222-8222-222222222222';
    private const EVENT_ID = '33333333-3333-4333-8333-333333333333';

    /** Actions that lead a new booking to the given status. */
    private const PATHS = [
        'pending' => [],
        'confirmed' => ['confirm'],
        'waitlisted' => ['waitlist'],
        'rejected' => ['reject'],
        'cancelled' => ['cancel'],
    ];

    /** Every allowed change; any other combination has to fail. */
    private const ALLOWED = [
        'confirm' => ['pending', 'waitlisted', 'confirmed'],
        'waitlist' => ['pending', 'waitlisted'],
        'reject' => ['pending', 'rejected'],
        'cancel' => ['pending', 'confirmed', 'waitlisted', 'cancelled'],
        'reopen' => ['rejected', 'cancelled', 'pending'],
    ];

    private const RESULT = [
        'confirm' => BookingStatus::Confirmed,
        'waitlist' => BookingStatus::Waitlisted,
        'reject' => BookingStatus::Rejected,
        'cancel' => BookingStatus::Cancelled,
        'reopen' => BookingStatus::Pending,
    ];

    public function testNewBookingIsPending(): void
    {
        $createdAt = new \DateTimeImmutable('2027-01-01 12:00:00');
        $booking = new Booking(self::ID, self::USER_ID, self::EVENT_ID, $createdAt);

        self::assertSame(BookingStatus::Pending, $booking->getStatus());
        self::assertSame(self::ID, $booking->getId());
        self::assertSame(self::USER_ID, $booking->getUserId());
        self::assertSame(self::EVENT_ID, $booking->getEventId());
        self::assertSame($createdAt, $booking->getCreatedAt());
    }

    /**
     * @dataProvider invalidIds
     */
    public function testRejectsInvalidUuid(string $id, string $userId, string $eventId): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Booking($id, $userId, $eventId, new \DateTimeImmutable());
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public function invalidIds(): iterable
    {
        yield 'booking id' => ['x', self::USER_ID, self::EVENT_ID];
        yield 'user id' => [self::ID, '', self::EVENT_ID];
        yield 'event id' => [self::ID, self::USER_ID, '123'];
    }

    /**
     * @dataProvider transitions
     */
    public function testTransition(string $from, string $action): void
    {
        $booking = new Booking(self::ID, self::USER_ID, self::EVENT_ID, new \DateTimeImmutable());

        foreach (self::PATHS[$from] as $step) {
            $this->apply($booking, $step);
        }

        if (!in_array($from, self::ALLOWED[$action], true)) {
            $this->expectException(InvalidBookingTransition::class);
        }

        $this->apply($booking, $action);

        self::assertSame(self::RESULT[$action], $booking->getStatus());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public function transitions(): iterable
    {
        foreach (array_keys(self::PATHS) as $from) {
            foreach (array_keys(self::ALLOWED) as $action) {
                yield "$action from $from" => [$from, $action];
            }
        }
    }

    private function apply(Booking $booking, string $action): void
    {
        match ($action) {
            'confirm' => $booking->confirm(),
            'waitlist' => $booking->waitlist(),
            'reject' => $booking->reject(),
            'cancel' => $booking->cancel(),
            'reopen' => $booking->reopen(),
            default => self::fail("Unknown action $action"),
        };
    }
}
