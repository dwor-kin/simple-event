<?php

declare(strict_types=1);

namespace App\UserManagement\Application\Service;

use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

class TokenBlacklistService
{
    private string $blacklistKey = 'token_blacklist';

    public function __construct(private readonly CacheItemPoolInterface $redis)
    {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function addTokenToBlacklist(string $token, int $ttl): void
    {
        $blacklistSet = $this->redis->getItem($this->blacklistKey);
        $tokens = $this->tokensFrom($blacklistSet);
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
        $tokens = $this->tokensFrom($blacklistSet);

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
        $tokens = $this->tokensFrom($blacklistSet);

        unset($tokens[md5($token)]);
        $blacklistSet->set($tokens);
        $this->redis->save($blacklistSet);
    }

    /**
     * @return array<string, int> token hash => expiry timestamp
     */
    private function tokensFrom(CacheItemInterface $item): array
    {
        /** @var array<string, int>|null $tokens */
        $tokens = $item->get();

        return $tokens ?? [];
    }
}
