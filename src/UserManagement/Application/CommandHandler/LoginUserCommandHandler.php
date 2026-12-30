<?php

declare(strict_types=1);

namespace App\UserManagement\Application\CommandHandler;

use App\UserManagement\Application\Command\LoginUserCommand;
use App\UserManagement\Domain\Repository\UserRepositoryInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;

class LoginUserCommandHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private JWTTokenManagerInterface $jwtManager
    ) {}

    public function __invoke(LoginUserCommand $command): string
    {
        $user = $this->userRepository->findByEmail($command->getEmail());

        if (!$user || !$this->passwordHasher->isPasswordValid($user, $command->getPassword())) {
            throw new AuthenticationException('Invalid credentials');
        }

        return $this->jwtManager->create($user);
    }
}

