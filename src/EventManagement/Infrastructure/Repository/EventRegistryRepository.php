<?php

namespace App\EventManagement\Infrastructure\Repository;

use App\EventManagement\Domain\Entity\Event;
use App\EventManagement\Domain\Entity\EventRegistry;
use App\EventManagement\Domain\Repository\EventRegistryRepositoryInterface;
use App\UserManagement\Domain\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class EventRegistryRepository extends ServiceEntityRepository implements EventRegistryRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function save(EventRegistry $eventRegistry): void
    {
        $this->getEntityManager()->persist($eventRegistry);
        $this->getEntityManager()->flush();
    }
}
