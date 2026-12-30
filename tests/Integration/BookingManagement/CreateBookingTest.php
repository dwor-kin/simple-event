<?php

declare(strict_types=1);

namespace App\Tests\Integration\BookingManagement;

use App\BookingManagement\Application\Message\CreateBookingCommand;
use App\BookingManagement\Domain\Entity\Booking;
use App\BookingManagement\Domain\Entity\BookingStatus;
use App\BookingManagement\Domain\Repository\BookingRepositoryInterface;
use App\UserManagement\Domain\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Ramsey\Uuid\Uuid;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class CreateBookingTest extends WebTestCase
{
    private const EVENT_ID = '33333333-3333-4333-8333-333333333333';

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $entityManager = $this->service(EntityManagerInterface::class);
        $schema = new SchemaTool($entityManager);
        $schema->dropDatabase();
        $schema->createSchema($entityManager->getMetadataFactory()->getAllMetadata());
    }

    public function testParticipantBookingIsQueuedForTheUserFromTheToken(): void
    {
        $user = $this->createUser(['ROLE_PARTICIPANT']);

        $this->request($user, ['eventId' => self::EVENT_ID, 'userId' => Uuid::uuid4()->toString()]);

        self::assertResponseStatusCodeSame(202);
        $transport = self::getContainer()->get('messenger.transport.async_booking');
        self::assertInstanceOf(InMemoryTransport::class, $transport);
        self::assertCount(1, $transport->getSent());
        $command = $transport->getSent()[0]->getMessage();
        self::assertInstanceOf(CreateBookingCommand::class, $command);
        self::assertSame($user->getUuid(), $command->userId);
        self::assertSame(self::EVENT_ID, $command->eventId);
    }

    public function testRejectsInvalidEventId(): void
    {
        $this->request($this->createUser(['ROLE_PARTICIPANT']), ['eventId' => 'abc']);

        self::assertResponseStatusCodeSame(400);
    }

    public function testRequiresParticipantRole(): void
    {
        $this->request($this->createUser(['ROLE_ORGANIZER']), ['eventId' => self::EVENT_ID]);

        self::assertResponseStatusCodeSame(403);
    }

    public function testRepositoryStoresAndFindsBooking(): void
    {
        $bookings = $this->service(BookingRepositoryInterface::class);
        $id = Uuid::uuid4()->toString();
        $userId = Uuid::uuid4()->toString();

        $bookings->save(new Booking($id, $userId, self::EVENT_ID, new \DateTimeImmutable()));
        $this->service(EntityManagerInterface::class)->clear();

        self::assertSame(BookingStatus::Pending, $bookings->findById($id)?->getStatus());
        self::assertSame($id, $bookings->findByUserAndEvent($userId, self::EVENT_ID)?->getId());
    }

    /**
     * @param list<string> $roles
     */
    private function createUser(array $roles): User
    {
        $user = (new User(Uuid::uuid4()->toString()))
            ->setEmail(sprintf('%s@example.test', implode('-', $roles)))
            ->setPassword('unused')
            ->setRoles($roles);

        $entityManager = $this->service(EntityManagerInterface::class);
        $entityManager->persist($user);
        $entityManager->flush();

        return $user;
    }

    /**
     * @param array<string, string> $body
     */
    private function request(User $user, array $body): void
    {
        $token = $this->service(JWTTokenManagerInterface::class)->create($user);

        $this->client->request(
            'POST',
            '/api/booking',
            server: ['HTTP_AUTHORIZATION' => 'Bearer ' . $token],
            content: json_encode($body, JSON_THROW_ON_ERROR),
        );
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
