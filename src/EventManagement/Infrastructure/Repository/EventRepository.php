<?php

namespace App\EventManagement\Infrastructure\Repository;

use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Repository\EventRepositoryInterface;
use App\UserManagement\Domain\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class EventRepository extends ServiceEntityRepository implements EventRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function save(Event $event): void
    {
        $this->getEntityManager()->persist($event);
        $this->getEntityManager()->flush();
    }

    public function findEventByHash($value): ?Event
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.hash = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
}
