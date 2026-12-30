<?php

declare(strict_types=1);

namespace App\Tests\Unit\BookingManagement;

use App\BookingManagement\Application\Handler\CreateBookingCommandHandler;
use App\BookingManagement\Application\Message\CreateBookingCommand;
use App\BookingManagement\Domain\Entity\BookingStatus;
use App\Shared\IntegrationEvent\BookingRequested;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class CreateBookingCommandHandlerTest extends TestCase
{
    private const ID = '11111111-1111-4111-8111-111111111111';
    private const USER_ID = '22222222-2222-4222-8222-222222222222';
    private const EVENT_ID = '33333333-3333-4333-8333-333333333333';

    private InMemoryBookingRepository $bookings;

    private CreateBookingCommandHandler $handler;

    /** @var list<object> */
    private array $published = [];

    protected function setUp(): void
    {
        $this->bookings = new InMemoryBookingRepository();
        $bus = $this->createStub(MessageBusInterface::class);
        $bus->method('dispatch')->willReturnCallback(function (object $message): Envelope {
            $this->published[] = $message;

            return new Envelope($message);
        });
        $this->handler = new CreateBookingCommandHandler($this->bookings, $bus);
    }

    public function testCreatesPendingBooking(): void
    {
        ($this->handler)($this->command());

        self::assertSame(BookingStatus::Pending, $this->bookings->findById(self::ID)?->getStatus());
    }

    public function testRepeatedCommandKeepsExistingBooking(): void
    {
        ($this->handler)($this->command());
        $this->bookings->findById(self::ID)?->confirm();

        ($this->handler)($this->command());

        self::assertCount(1, $this->bookings->bookings);
        self::assertSame(BookingStatus::Confirmed, $this->bookings->findById(self::ID)?->getStatus());
    }

    public function testReopensCancelledBooking(): void
    {
        ($this->handler)($this->command());
        $this->bookings->findById(self::ID)?->cancel();

        ($this->handler)($this->command());

        self::assertSame(BookingStatus::Pending, $this->bookings->findById(self::ID)?->getStatus());
    }

    public function testRequestsSeatWhileBookingIsPending(): void
    {
        ($this->handler)($this->command());
        ($this->handler)($this->command());

        self::assertCount(2, $this->published);
        self::assertInstanceOf(BookingRequested::class, $this->published[0]);
        self::assertSame(self::ID, $this->published[0]->bookingId);

        $this->bookings->findById(self::ID)?->confirm();
        ($this->handler)($this->command());

        self::assertCount(2, $this->published);
    }

    private function command(): CreateBookingCommand
    {
        return new CreateBookingCommand(self::ID, self::USER_ID, self::EVENT_ID);
    }
}
