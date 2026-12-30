<?php

declare(strict_types=1);

namespace App\__Legacy\Repository;

use App\__Legacy\Entity\User;
use Doctrine\DBAL\LockMode;

interface UserRepositoryInterface
{
    public function find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null): object|null;

    public function findAll();

    public function save(User $user): void;
}
