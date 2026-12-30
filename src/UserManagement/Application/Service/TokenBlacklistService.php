<?php

namespace App\UserManagement\Application\Service;

use Psr\Cache\InvalidArgumentException;
use Symfony\Component\Cache\Adapter\RedisAdapter;

class TokenBlacklistService
{
    private string $blacklistKey = 'token_blacklist';

    public function __construct(readonly private RedisAdapter $redis)
    {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function addTokenToBlacklist(string $token, int $ttl): void
    {
        $blacklistSet = $this->redis->getItem($this->blacklistKey);
        $tokens = $blacklistSet->get() ?? [];
        $tokens[md5($token)] = time() + $ttl;

        $blacklistSet->set($tokens);
        $blacklistSet->expiresAfter($ttl);
        $this->redis->save($blacklistSet);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function isTokenBlacklisted(string $token): bool
    {
        $blacklistSet = $this->redis->getItem($this->blacklistKey);
        $tokens = $blacklistSet->get() ?? [];

        $currentTime = time();
        $tokens = array_filter($tokens, fn($expiry) => $expiry > $currentTime);
        $this->redis->save($blacklistSet->set($tokens));

        return isset($tokens[md5($token)]);
    }

    /**
     * @throws InvalidArgumentException
     */
    public function removeTokenFromBlacklist(string $token): void
    {
        $blacklistSet = $this->redis->getItem($this->blacklistKey);
        $tokens = $blacklistSet->get() ?? [];

        unset($tokens[md5($token)]);
        $blacklistSet->set($tokens);
        $this->redis->save($blacklistSet);
    }
}
