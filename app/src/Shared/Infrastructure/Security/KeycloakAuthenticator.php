<?php

namespace App\Shared\Infrastructure\Security;

use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Psr\Log\LoggerInterface;

class KeycloakAuthenticator extends AbstractAuthenticator
{
    private ?array $jwksKeys = null;
    private ?int $jwksFetchedAt = null;

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly string $keycloakUrl,
        private readonly string $realm,
        private readonly LoggerInterface $logger
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return str_starts_with($request->getPathInfo(), '/api/')
            && $request->headers->has('Authorization');
    }

    public function authenticate(Request $request): Passport
    {
        $header = $request->headers->get('Authorization');
        if (!str_starts_with($header, 'Bearer ')) {
            throw new BadCredentialsException('Invalid Authorization header');
        }

        $token = substr($header, 7);
        $keys = $this->fetchJwks();
        $payload = JWT::decode($token, $keys);

        $keycloakId = $payload->sub;
        $email = $payload->email ?? '';
        $displayName = $payload->preferred_username ?? $payload->name ?? $email;

        $user = $this->userRepository->findByKeycloakId($keycloakId);
        if (null === $user) {
            $user = new User($keycloakId, $email, $displayName);
            $this->userRepository->save($user);
        }

        $roles = $payload->realm_access->roles ?? [];
        $roles[] = 'ROLE_USER';

        return new SelfValidatingPassport(
            new UserBadge($keycloakId, fn () => new KeycloakUser(
                $keycloakId,
                $email,
                $roles,
            )),
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new JsonResponse(
            ['error' => 'Authentication failed: '.$exception->getMessageKey()],
            Response::HTTP_UNAUTHORIZED,
        );
    }

    private function fetchJwks(): array
    {
        $now = time();
        if (null !== $this->jwksKeys && null !== $this->jwksFetchedAt && ($now - $this->jwksFetchedAt) < 3600) {
            return $this->jwksKeys;
        }
    
        $url = rtrim($this->keycloakUrl, '/').'/realms/'.rawurlencode($this->realm).'/protocol/openid-connect/certs';
        $this->logger->info(sprintf('CURRENT auth url %s', $url));
        $context = stream_context_create([
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);
        $response = @file_get_contents($url, false, $context);

        if (false === $response) {
            throw new AuthenticationException('Failed to fetch JWKS from Keycloak');
        }

        $jwks = json_decode($response, true);

        $this->jwksKeys = JWK::parseKeySet($jwks);
        $this->jwksFetchedAt = $now;

        return $this->jwksKeys;
    }
}
