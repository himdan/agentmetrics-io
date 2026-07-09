<?php

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\AuthorizeGitHubCommand;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\OAuthState;
use App\Context\Integration\Domain\OAuthStateRepositoryInterface;
use App\Shared\Domain\OrganizationId;

class AuthorizeGitHubHandler
{
    private const STATE_TTL = 600;

    public function __construct(
        private readonly OAuthStateRepositoryInterface $oauthStateRepository,
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly string $githubClientId,
        private readonly string $githubRedirectUri,
    ) {
    }

    public function __invoke(AuthorizeGitHubCommand $command): array
    {
        $stateRaw = bin2hex(random_bytes(32));
        $stateHash = hash('sha256', $stateRaw);
        $expiresAt = new \DateTimeImmutable('+'.self::STATE_TTL.' seconds');

        $integrationId = $command->getIntegrationId();

        if (null !== $integrationId) {
            $integration = $this->integrationRepository->findById($integrationId);
            if (null === $integration) {
                throw new \RuntimeException('Integration not found.');
            }
            $organizationId = $integration->getOrganizationId();
        } else {
            $organizationId = new OrganizationId($command->getOrganizationId());
        }

        $oauthState = new OAuthState(
            organizationId: $organizationId,
            state: $stateHash,
            expiresAt: $expiresAt,
            integrationId: $integrationId,
        );
        $this->oauthStateRepository->save($oauthState);

        $extra = null !== $integrationId ? '&action=reconnect&organizationId='.$organizationId->value : '';
        $redirectUri = \sprintf(
            'https://github.com/login/oauth/authorize?client_id=%s&redirect_uri=%s&state=%s&scope=%s',
            $this->githubClientId,
            urlencode($this->githubRedirectUri.sprintf('?osid=%s%s', $oauthState->getId(), $extra)),
            $stateRaw,
            urlencode('repo,read:org,read:project'),
        );

        return [
            'redirect_url' => $redirectUri,
            'state' => $stateRaw,
        ];
    }
}
