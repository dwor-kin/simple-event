<?php

namespace App\UserManagement\Application\Service;

use App\Shared\ValueObject\ArrayVO;
use App\UserManagement\Application\DTO\CreateUserDTO;
use App\UserManagement\Application\Factory\CreateUserEntityFactory;
use App\UserManagement\Domain\Repository\UserRepositoryInterface;
use App\UserManagement\Domain\ValueObject\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class CreateUserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private SerializerInterface $serializer,
        private UserPasswordHasherInterface $passwordHasher
    ) {}
    public function handle(string $email, string $password, array $role): string
    {
        $user = (new CreateUserEntityFactory())->createFromDTO(
            new CreateUserDTO(
                new Email($email),
                new ArrayVO($role)
            )
        );

        $passwordHash = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($passwordHash);
        $this->userRepository->save($user);

        return $this->serializer->serialize($user, 'json');
    }
}
