<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApiAuthenticationTest extends WebTestCase
{
    public function testProtectedEndpointRequiresToken(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/event/create');

        self::assertResponseStatusCodeSame(401);
    }

    public function testProtectedEndpointRejectsInvalidToken(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/event/create', server: ['HTTP_AUTHORIZATION' => 'Bearer abc.def.ghi']);

        self::assertResponseStatusCodeSame(401);
    }
}
