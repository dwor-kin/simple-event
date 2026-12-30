<?php

namespace App\EventManagement\Domain\Repository;

use App\EventManagement\Domain\Entity\Event;
use Doctrine\DBAL\LockMode;

interface EventRepositoryInterface
{
    public function find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null): object|null;

    public function findAll();

    public function save(Event $event): void;

    public function findEventByHash(string $value): ?Event;
}

