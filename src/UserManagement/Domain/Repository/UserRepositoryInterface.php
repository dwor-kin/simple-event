<?php

declare(strict_types=1);

namespace App\UserManagement\Domain\Repository;

use App\UserManagement\Domain\Entity\User;
use Doctrine\DBAL\LockMode;

interface UserRepositoryInterface
{
    public function find(mixed $id, LockMode|int|null $lockMode = null, int|null $lockVersion = null): object|null;

    public function findAll();

    public function save(User $user): void;

    public function findByEmail(string $email): ?User;
}
