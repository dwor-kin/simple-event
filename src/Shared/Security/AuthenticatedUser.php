<?php

declare(strict_types=1);

namespace App\Shared\Security;

use Symfony\Component\Security\Core\User\UserInterface;

/**
 * What other contexts may know about the logged in user.
 */
interface AuthenticatedUser extends UserInterface
{
    public function getUuid(): string;
}
