<?php

declare(strict_types=1);

namespace App\Tests\Unit\UserManagement;

use App\UserManagement\Application\Service\TokenBlacklistService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

final class TokenBlacklistServiceTest extends TestCase
{
    public function testTokenIsBlacklistedUntilRemoved(): void
    {
        $service = new TokenBlacklistService(new ArrayAdapter());

        self::assertFalse($service->isTokenBlacklisted('token'));

        $service->addTokenToBlacklist('token', 60);
        self::assertTrue($service->isTokenBlacklisted('token'));

        $service->removeTokenFromBlacklist('token');
        self::assertFalse($service->isTokenBlacklisted('token'));
    }
}
