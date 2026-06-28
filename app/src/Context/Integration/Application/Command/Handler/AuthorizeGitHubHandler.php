<?php

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\AuthorizeGitHubCommand;
use App\Context\Integration\Domain\OAuthState;
use App\Context\Integration\Domain\OAuthStateRepositoryInterface;
use App\Shared\Domain\OrganizationId;

class AuthorizeGitHubHandler
{
    private const STATE_TTL = 600;

    public function __construct(
        private readonly OAuthStateRepositoryInterface $oauthStateRepository,
        private readonly string $githubClientId,
        private readonly string $githubRedirectUri,
    ) {
    }

    public function __invoke(AuthorizeGitHubCommand $command): array
    {
        $stateRaw = bin2hex(random_bytes(32));
        $stateHash = hash('sha256', $stateRaw);
        $expiresAt = new \DateTimeImmutable('+'.self::STATE_TTL.' seconds');

        $oauthState = new OAuthState(
            new OrganizationId($command->getOrganizationId()),
            $stateHash,
            $expiresAt,
        );
        $this->oauthStateRepository->save($oauthState);

        $redirectUri = \sprintf(
            'https://github.com/login/oauth/authorize?client_id=%s&redirect_uri=%s&state=%s&scope=%s',
            $this->githubClientId,
            urlencode($this->githubRedirectUri.sprintf('?osid=%s', $oauthState->getId())),
            $stateRaw,
            urlencode('repo read:org admin:repo_hooks'),
        );

        return [
            'redirect_url' => $redirectUri,
            'state' => $stateRaw,
        ];
    }
}
