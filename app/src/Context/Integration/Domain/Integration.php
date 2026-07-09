<?php

namespace App\Context\Integration\Domain;

use App\Shared\Domain\OrganizationId;
use Symfony\Component\Uid\UuidV7;

class Integration
{
    private UuidV7 $id;
    private OrganizationId $organizationId;
    private string $providerType;
    private OAuthToken $oauthToken;
    private string $scopes;
    private ?string $webhookSecret;
    private \DateTimeImmutable $connectedAt;

    public function __construct(
        OrganizationId $organizationId,
        string $providerType,
        OAuthToken $oauthToken,
        string $scopes,
        ?string $webhookSecret = null,
    ) {
        $this->id = new UuidV7();
        $this->organizationId = $organizationId;
        $this->providerType = $providerType;
        $this->oauthToken = $oauthToken;
        $this->scopes = $scopes;
        $this->webhookSecret = $webhookSecret;
        $this->connectedAt = new \DateTimeImmutable();
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }

    public function getOrganizationId(): OrganizationId
    {
        return $this->organizationId;
    }

    public function getProviderType(): string
    {
        return $this->providerType;
    }

    public function getOAuthToken(): OAuthToken
    {
        return $this->oauthToken;
    }

    public function getScopes(): string
    {
        return $this->scopes;
    }

    public function getWebhookSecret(): ?string
    {
        return $this->webhookSecret;
    }

    public function getConnectedAt(): \DateTimeImmutable
    {
        return $this->connectedAt;
    }

    public function refreshToken(OAuthToken $token): void
    {
        $this->oauthToken = $token;
    }

    public function setWebhookSecret(string $secret): void
    {
        $this->webhookSecret = $secret;
    }

    public function setScopes(string $scopes): void
    {
        $this->scopes = $scopes;
    }

    public function touchConnectedAt(): void
    {
        $this->connectedAt = new \DateTimeImmutable();
    }

    public function disconnect(): void
    {
        $this->oauthToken = new OAuthToken('');
        $this->webhookSecret = null;
    }
}
