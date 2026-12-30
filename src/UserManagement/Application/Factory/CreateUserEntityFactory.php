<?php

declare(strict_types=1);

namespace App\UserManagement\Application\Factory;

use App\UserManagement\Application\DTO\CreateUserDTO;
use App\UserManagement\Domain\Entity\User;
use Ramsey\Uuid\Uuid;

final class CreateUserEntityFactory
{
    public function createFromDTO(CreateUserDTO $dto): User
    {
        $user = new User(
            Uuid::uuid4()->toString()
        );

        $user->setEmail($dto->getEmail()->getValue());
        $user->setRoles($dto->getRoles()->getValues());

        return $user;
    }
}
