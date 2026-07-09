<?php

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\CompleteGitHubOAuthCommand;
use App\Context\Integration\Domain\Integration;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\OAuthStateRepositoryInterface;
use App\Context\Integration\Domain\OAuthToken;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CompleteGitHubOAuthHandler
{
    public function __construct(
        private readonly OAuthStateRepositoryInterface $oauthStateRepository,
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly HttpClientInterface $httpClient,
        private readonly LoggerInterface $logger,
        private readonly string $githubClientId,
        private readonly string $githubClientSecret,
    ) {
    }

    public function __invoke(CompleteGitHubOAuthCommand $command): Integration
    {
        $osid = $command->getOsid();
        $oauthState = $this->oauthStateRepository->findById($osid);

        if (null === $oauthState || $oauthState->isExpired()) {
            throw new \RuntimeException('Invalid or expired OAuth state.');
        }

        $organizationId = $oauthState->getOrganizationId();

        $tokenMeta = $this->exchangeCodeForToken($command->getCode());
        if (null === $tokenMeta) {
            throw new \RuntimeException('Failed to exchange authorization code for access token.');
        }

        $integrationId = $oauthState->getIntegrationId();

        if (null !== $integrationId) {
            $integration = $this->integrationRepository->findById($integrationId);
            if (null === $integration) {
                throw new \RuntimeException('Integration not found.');
            }

            $integration->refreshToken(new OAuthToken($tokenMeta['access_token']));
            $integration->setScopes($tokenMeta['scope']);
            $integration->touchConnectedAt();
        } else {
            $existing = $this->integrationRepository->findByOrganizationAndType($organizationId->value, 'github');
            if (null !== $existing) {
                throw new \RuntimeException('An integration for this provider already exists for this organization.');
            }

            $integration = new Integration(
                organizationId: $organizationId,
                providerType: 'github',
                oauthToken: new OAuthToken($tokenMeta['access_token']),
                scopes: $tokenMeta['scope'],
            );
        }

        $this->integrationRepository->save($integration);
        $this->oauthStateRepository->remove($oauthState);

        return $integration;
    }

    private function exchangeCodeForToken(string $code): ?array
    {
        try {
            $response = $this->httpClient->request('POST', 'https://github.com/login/oauth/access_token', [
                'headers' => ['Accept' => 'application/json'],
                'body' => [
                    'client_id' => $this->githubClientId,
                    'client_secret' => $this->githubClientSecret,
                    'code' => $code,
                ],
            ]);

            $data = $response->toArray();

            return $data ?? null;
        } catch (JsonException) {
            return null;
        }
    }
}
