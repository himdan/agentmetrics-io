<?php

namespace App\Shared\Infrastructure\Doctrine\Type;

use App\Context\Integration\Domain\OAuthToken;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

class OAuthTokenType extends Type
{
    public const NAME = 'oauth_token';

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getClobTypeDeclarationSQL($column);
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?OAuthToken
    {
        if (null === $value || '' === $value) {
            return null;
        }

        $decoded = base64_decode($value, true);
        if (false === $decoded || SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES > strlen($decoded)) {
            return null;
        }

        $key = $this->getEncryptionKey();
        $nonce = substr($decoded, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
        $ciphertext = substr($decoded, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);

        $plaintext = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt($ciphertext, '', $nonce, $key);

        return false !== $plaintext ? new OAuthToken($plaintext) : null;
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value || '' === (string) $value) {
            return null;
        }

        $token = (string) $value;

        $key = $this->getEncryptionKey();
        $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
        $ciphertext = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt($token, '', $nonce, $key);

        return base64_encode($nonce.$ciphertext);
    }

    public function getName(): string
    {
        return self::NAME;
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }

    private function getEncryptionKey(): string
    {
        $secret = $_ENV['APP_SECRET'] ?? '';
        if ('' === $secret) {
            throw new \RuntimeException('APP_SECRET must be set for encrypted fields.');
        }

        return sodium_crypto_generichash($secret, '', SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_KEYBYTES);
    }
}
