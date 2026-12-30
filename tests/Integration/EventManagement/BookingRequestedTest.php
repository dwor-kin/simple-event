<?php

declare(strict_types=1);

namespace App\Tests\Integration\EventManagement;

use App\EventManagement\Application\Handler\BookingRequestedHandler;
use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Repository\EventRepositoryInterface;
use App\Shared\Infrastructure\Messenger\IntegrationEventSerializer;
use App\Shared\IntegrationEvent\BookingRequested;
use App\Shared\IntegrationEvent\SeatRejected;
use App\Shared\IntegrationEvent\SeatReserved;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Stamp\RedeliveryStamp;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;

final class BookingRequestedTest extends KernelTestCase
{
    protected function setUp(): void
    {
        $entityManager = $this->service(EntityManagerInterface::class);
        $schema = new SchemaTool($entityManager);
        $schema->dropDatabase();
        $schema->createSchema($entityManager->getMetadataFactory()->getAllMetadata());
    }

    public function testReservesLastSeatOnceForDuplicatedRequest(): void
    {
        $eventId = $this->createEvent(1);
        $request = $this->request($eventId);
        $handler = $this->service(BookingRequestedHandler::class);

        $handler($request);
        $this->service(EntityManagerInterface::class)->clear();
        $handler($request);
        $this->service(EntityManagerInterface::class)->clear();

        $event = $this->service(EventRepositoryInterface::class)->find($eventId);
        self::assertInstanceOf(Event::class, $event);
        self::assertSame(0, $event->getAvailablePlaces());
        self::assertCount(1, $event->getRegistrations());
        self::assertSame([SeatReserved::class, SeatReserved::class], array_map(get_class(...), $this->replies()));
    }

    public function testRejectsWhenNoSeatsAreLeft(): void
    {
        ($this->service(BookingRequestedHandler::class))($this->request($this->createEvent(0)));

        $reply = $this->replies()[0];
        self::assertInstanceOf(SeatRejected::class, $reply);
        self::assertSame(SeatRejected::NO_SEATS, $reply->reason);
    }

    public function testRejectsUnknownEvent(): void
    {
        ($this->service(BookingRequestedHandler::class))($this->request(Uuid::uuid4()->toString()));

        $reply = $this->replies()[0];
        self::assertInstanceOf(SeatRejected::class, $reply);
        self::assertSame(SeatRejected::EVENT_NOT_FOUND, $reply->reason);
    }

    public function testMessageTravelsAsJsonWithStableTypeAndKeepsRetryCount(): void
    {
        // The container may wrap the serializer (message signing), so only the interface is certain.
        $serializer = self::getContainer()->get(IntegrationEventSerializer::class);
        self::assertInstanceOf(SerializerInterface::class, $serializer);
        $message = $this->request(Uuid::uuid4()->toString());

        $encoded = $serializer->encode(new Envelope($message, [new RedeliveryStamp(2)]));

        self::assertSame('booking.requested', $encoded['headers']['type'] ?? null);
        self::assertJson($encoded['body']);

        $decoded = $serializer->decode($encoded);
        self::assertEquals($message, $decoded->getMessage());
        self::assertSame(2, $decoded->last(RedeliveryStamp::class)?->getRetryCount());
    }

    private function createEvent(int $places): string
    {
        $event = new Event(Uuid::uuid4()->toString());
        $event->setCreator(Uuid::uuid4()->toString());
        $event->setName('Test');
        $event->setDescription('Test');
        $event->setStart(new \DateTimeImmutable('2027-06-01'));
        $event->setEnd(new \DateTimeImmutable('2027-06-02'));
        $event->setAvailablePlaces($places);
        $event->setLimited(1);
        $event->setCreatedAt(new \DateTimeImmutable());
        $event->setHash(hash('sha256', 'test'));

        $this->service(EventRepositoryInterface::class)->save($event);
        $id = $event->getUuid();
        $this->service(EntityManagerInterface::class)->clear();

        return $id;
    }

    private function request(string $eventId): BookingRequested
    {
        return new BookingRequested(
            Uuid::uuid4()->toString(),
            Uuid::uuid4()->toString(),
            '22222222-2222-4222-8222-222222222222',
            $eventId,
            '2027-01-01T00:00:00+00:00',
        );
    }

    /**
     * @return list<object>
     */
    private function replies(): array
    {
        $transport = self::getContainer()->get('messenger.transport.async_seat_results');
        self::assertInstanceOf(InMemoryTransport::class, $transport);

        return array_values(array_map(
            static fn (Envelope $envelope): object => $envelope->getMessage(),
            [...$transport->getSent()],
        ));
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    private function service(string $class): object
    {
        $service = self::getContainer()->get($class);
        self::assertInstanceOf($class, $service);

        return $service;
    }
}
