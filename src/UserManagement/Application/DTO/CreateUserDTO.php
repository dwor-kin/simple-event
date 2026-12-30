<?php

declare(strict_types=1);

namespace App\UserManagement\Application\DTO;

use App\Shared\ValueObject\ArrayVO;
use App\UserManagement\Domain\ValueObject\Email;

readonly class CreateUserDTO
{
    public function __construct(
        private Email $email,
        private ArrayVO $roles
    ) {}

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getRoles(): ArrayVO
    {
        return $this->roles;
    }
}