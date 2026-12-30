<?php

namespace App\UserManagement\Application\Security;

use App\UserManagement\Application\Service\TokenBlacklistService;
use Lexik\Bundle\JWTAuthenticationBundle\Security\Authenticator\JWTAuthenticator;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Lexik\Bundle\JWTAuthenticationBundle\TokenExtractor\TokenExtractorInterface;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Psr\Cache\InvalidArgumentException;

class JWTBlacklistAuthenticator extends JWTAuthenticator
{
    private TokenBlacklistService $tokenBlackService;

    public function __construct(
        JWTTokenManagerInterface $jwtManager,
        EventDispatcherInterface $eventDispatcher,
        TokenExtractorInterface $tokenExtractor,
        UserProviderInterface $userProvider,
        private readonly TokenBlacklistService $tokenBlacklistService,
        ?TranslatorInterface $translator = null
    ) {
        parent::__construct($jwtManager, $eventDispatcher, $tokenExtractor, $userProvider, $translator);
    }

    /**
     * @param Request $request
     * @return Passport
     * @throws InvalidArgumentException
     */
    public function authenticate(Request $request): Passport
    {
        $token = $this->getTokenExtractor()->extract($request);

        if (!$token) {
            throw new CustomUserMessageAuthenticationException('No JWT token found.');
        }

        if ($this->tokenBlacklistService->isTokenBlacklisted($token)) {
            throw new CustomUserMessageAuthenticationException('This token has been blacklisted.');
        }

        return parent::authenticate($request);
    }
}
