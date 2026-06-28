<?php

namespace App\Context\Integration\Domain;

class OAuthToken
{
    private string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function isEmpty(): bool
    {
        return '' === $this->token;
    }

    public function __toString()
    {
        return $this->token;
    }
}
