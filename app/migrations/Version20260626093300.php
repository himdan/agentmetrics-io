<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260626093300 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE integration_integration (provider_type VARCHAR(50) NOT NULL, provider_uid VARCHAR(255) NOT NULL, oauth_token TEXT NOT NULL, provider_config JSON NOT NULL, scopes VARCHAR(500) NOT NULL, webhook_secret VARCHAR(255) DEFAULT NULL, connected_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, organization_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_8917203E32C8A3DE ON integration_integration (organization_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_org_provider ON integration_integration (organization_id, provider_type)');
        $this->addSql('CREATE TABLE integration_oauth_state (state VARCHAR(128) NOT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, organization_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_506E754F32C8A3DE ON integration_oauth_state (organization_id)');
        $this->addSql('CREATE INDEX idx_oauth_state_expires ON integration_oauth_state (expires_at)');
        $this->addSql('ALTER TABLE integration_integration ADD CONSTRAINT FK_8917203E32C8A3DE FOREIGN KEY (organization_id) REFERENCES identity_organization (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE integration_oauth_state ADD CONSTRAINT FK_506E754F32C8A3DE FOREIGN KEY (organization_id) REFERENCES identity_organization (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE integration_integration DROP CONSTRAINT FK_8917203E32C8A3DE');
        $this->addSql('ALTER TABLE integration_oauth_state DROP CONSTRAINT FK_506E754F32C8A3DE');
        $this->addSql('DROP TABLE integration_integration');
        $this->addSql('DROP TABLE integration_oauth_state');
    }
}
