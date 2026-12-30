<?php

namespace App\EventManagement\Domain\Repository;

use App\EventManagement\Domain\Entity\EventRegistry;
use Doctrine\DBAL\LockMode;

interface EventRegistryRepositoryInterface
{
    public function find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null): object|null;

    public function findAll();

    public function save(EventRegistry $eventRegistry): void;
}

