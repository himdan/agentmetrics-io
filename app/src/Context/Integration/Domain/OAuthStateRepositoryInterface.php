<?php

namespace App\Context\Integration\Domain;

interface OAuthStateRepositoryInterface
{
    public function save(OAuthState $state): void;

    public function findByState(string $state): ?OAuthState;

    public function findById(string $id): ?OAuthState;

    public function remove(OAuthState $state): void;
}
