<?php

namespace App\__Legacy\Service;

use App\__Legacy\Entity\User;
use App\__Legacy\Repository\UserRepositoryInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class CreateUserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly SerializerInterface $serializer
    ) {}
    public function handle(string $email, string $password): string
    {
       $user = new User();
       $user->setEmail($email);
       $user->setPassword($password);

       $this->userRepository->save($user);

       return $this->serializer->serialize($user, 'json');
    }
}