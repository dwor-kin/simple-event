<?php

declare(strict_types=1);

namespace App\BookingManagement\Infrastructure\Repository;

use App\BookingManagement\Domain\Entity\Booking;
use App\BookingManagement\Domain\Repository\BookingRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Booking>
 */
final class BookingRepository extends ServiceEntityRepository implements BookingRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    public function save(Booking $booking): void
    {
        $this->getEntityManager()->persist($booking);
        $this->getEntityManager()->flush();
    }

    public function findById(string $id): ?Booking
    {
        return $this->find($id);
    }

    public function findByUserAndEvent(string $userId, string $eventId): ?Booking
    {
        return $this->findOneBy(['userId' => $userId, 'eventId' => $eventId]);
    }
}
